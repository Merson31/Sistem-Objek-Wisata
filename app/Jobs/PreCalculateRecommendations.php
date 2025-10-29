<?php

namespace App\Jobs;

use Illuminate\Support\Str;
use Illuminate\Bus\Queueable;
use App\Models\TouristAttraction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Sastrawi\Stemmer\StemmerFactory;

class PreCalculateRecommendations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $attractionId;
    private $stemmer;
    private $stopwords;

    public function __construct($attractionId)
    {
        $this->attractionId = $attractionId;

        // Inisialisasi stemmer Sastrawi
        $stemmerFactory = new StemmerFactory();
        $this->stemmer = $stemmerFactory->createStemmer();

        // Daftar stopwords Bahasa Indonesia
        $this->stopwords = $this->getStopwords();
    }

    private function getStopwords()
    {
        return [
            'yang', 'di', 'ke', 'dari', 'pada', 'dalam', 'untuk', 'ini', 'itu',
            'dan', 'atau', 'dengan', 'sebagai', 'adalah', 'bagi', 'tentang', 'saat',
            'sudah', 'akan', 'oleh', 'sebuah', 'juga', 'serta', 'dapat', 'yaitu', 'merupakan',
            'agar', 'sehingga', 'bila', 'jika', 'namun', 'tetapi', 'selain', 'antara', 'sampai',
            'daripada', 'berupa', 'telah', 'karena', 'supaya', 'mungkin', 'lebih', 'kurang',
            'lalu', 'kemudian', 'setelah', 'sebelum', 'diantara', 'melalui', 'terhadap', 'menurut',
            'sebagainya', 'terutama', 'misalnya', 'contoh', 'hanya', 'dulu', 'sekarang', 'lagi',
            'masih', 'tentu', 'atas', 'ada', 'tidak', 'semua', 'setiap', 'terletak', 'ingin', 
            'seperti', 'cocok', 'menawarkan', 'menikmati', 'sambil', 'suasana', 'dikenal',

            'kelurahan', 'lembang', 'kecamatan', 'wilayah', 'kawasan', 
            'objek', 'area', 'wisata', 'wisatawan', 'tempat', 'lokasi', 'fasilitas', 'daya', 'tarik'
        ];
    }

    private function preprocessText($text)
    {
        // Konversi tag html
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        // Menghapus tag HTML
        $text = strip_tags($text);
        
        // 1. Case Folding
        $text = Str::lower($text);

        // Regex untuk menghapus karakter non-huruf
        $text = preg_replace('/[^\p{L}\s]/u', '', $text);

        // 2. Tokenizing: Pecah teks menjadi kata-kata
        $tokens = collect(preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY));

        // 3. Stopword Removal
        $tokens = $tokens->filter(function($token) {
            return !in_array($token, $this->stopwords);
        });

        // 4. Stemming
        $stemmedTokens = $tokens->map(function($token) {
            return $this->stemmer->stem($token);
        });

        return $stemmedTokens->values();
    }

    private function calculateTFIDF(Collection $documents, $allDocuments)
    {
        // Hitung Term Frequency (TF)
        $tfResults = $documents->map(function ($document, $index) {
            if (is_array($document) && isset($document['attraction_id']) && isset($document['tokens'])) {
                $attractionId = $document['attraction_id'];
                $tokens = collect($document['tokens']);
            } else {
                $attractionId = "Document_{$index}";
                $tokens = $document;
            }
            
            // Hitung frekuensi kata dalam dokumen
            $termFrequency = $tokens->countBy();
            $totalWords = $tokens->count();

            // Normalisasi frekuensi kata (relative frequency)
            $normalizedTermFrequency = $termFrequency->map(function ($freq) use ($totalWords) {
                return $totalWords > 0 ? $freq / $totalWords : 0;
            });

            Log::info("Attraction {$attractionId} - Normalized Term Frequency", $normalizedTermFrequency->toArray());

            return $normalizedTermFrequency;
        });

        // Gabungkan token dari dokumen lain dan dokumen yang sedang dianalisis
        $allTokens = $allDocuments->flatMap(function ($attraction) {
            return $this->preprocessText($attraction->description);
        })->unique();

        // Tambahkan token dari dokumen yang sedang dianalisis
        $currentTokens = $documents->first()['tokens'];
        $allTokens = $allTokens->merge($currentTokens)->unique();

        // Total dokumen (N) dihitung dari dokumen lain ditambah dokumen yang dianalisis
        $N = $allDocuments->count() + $documents->count();

        // Hitung IDF untuk setiap token menggunakan rumus dasar: idf(t) = log(N / df(t))
        $idfResults = $allTokens->mapWithKeys(function ($token) use ($allDocuments, $documents, $N) {
            // Hitung dokumen dari $allDocuments yang mengandung token
            $documentsWithToken = $allDocuments->filter(function ($attraction) use ($token) {
                return $this->preprocessText($attraction->description)->contains($token);
            });
            // Jika dokumen yang sedang dianalisis mengandung token, tambahkan ke hitungan
            if ($documents->first()['tokens']->contains($token)) {
                $documentsWithToken = $documentsWithToken->push($documents->first());
            }
            $df = count($documentsWithToken);
            Log::info("Token '{$token}' present in attractions", [
                'document_count' => $df
            ]);
            $idf = $df > 0 ? log($N / $df) : 0;
            Log::info("IDF for token '{$token}'", ['idf' => $idf, 'N' => $N, 'df' => $df]);
            return [$token => $idf];
        });

        // Kombinasikan TF dan IDF untuk membentuk vektor TF-IDF
        $tfidfResults = $tfResults->map(function ($termFreq, $index) use ($idfResults, $documents) {
            $doc = $documents->get($index);
            $attractionId = (is_array($doc) && isset($doc['attraction_id'])) ? $doc['attraction_id'] : "Document_{$index}";
            $tfidf = $termFreq->mapWithKeys(function ($tf, $token) use ($idfResults) {
                $idf = $idfResults->get($token, 0);
                return [$token => $tf * $idf];
            });
            Log::info("Attraction {$attractionId} - TF-IDF Vector", $tfidf->toArray());
            return $tfidf;
        });

        return $tfidfResults;
    }

    // Fungsi untuk menghitung cosine similarity dengan logging detail
    private function calculateCosineSimilarity($vec1, $vec2, $attractionId = null)
    {
        $allTokens = collect($vec1->keys())->merge($vec2->keys())->unique();
        $vector1 = $allTokens->map(fn($token) => $vec1->get($token, 0));
        $vector2 = $allTokens->map(fn($token) => $vec2->get($token, 0));
        $dotProduct = $vector1->zip($vector2)->sum(fn($pair) => $pair[0] * $pair[1]);
        $magnitude1 = sqrt($vector1->sum(fn($value) => $value ** 2));
        $magnitude2 = sqrt($vector2->sum(fn($value) => $value ** 2));
        $similarity = ($magnitude1 && $magnitude2) ? $dotProduct / ($magnitude1 * $magnitude2) : 0;
        
        if ($attractionId) {
            Log::info("Attraction {$attractionId} - Vector Calculation Details", [
                'allTokens'      => $allTokens->toArray(),
                'vector1'        => $vector1->toArray(),
                'vector2'        => $vector2->toArray(),
                'dotProduct'     => $dotProduct,
                'magnitude1'     => $magnitude1,
                'magnitude2'     => $magnitude2,
                'cosineSimilarity' => $similarity
            ]);
        }
        
        return $similarity;
    }

    private function calculateRecommendations($attraction, $allAttractions)
    {
        $currentDescription = $this->preprocessText($attraction->description);
        $currentTfIdf = $this->calculateTFIDF(collect([[ 
            'attraction_id' => $attraction->id,
            'tokens'        => $currentDescription
        ]]), $allAttractions);

        $analyzedTfIdf = $currentTfIdf->first();
        Log::info("=== ANALYZED ATTRACTION (ID: {$attraction->id}) TF-IDF DETAILS ===");
        foreach ($analyzedTfIdf as $token => $value) {
            Log::info("Token: '{$token}'", ['tfidf' => $value]);
        }

        return $allAttractions->map(function ($item) use ($currentTfIdf, $allAttractions) {
            Log::info("=== START Processing Recommendation for Attraction ID: {$item->id} ===");
            $itemDescription = $this->preprocessText($item->description);
            $itemTfIdf = $this->calculateTFIDF(collect([[ 
                'attraction_id' => $item->id,
                'tokens'        => $itemDescription
            ]]), $allAttractions);
            $similarity = $this->calculateCosineSimilarity($currentTfIdf->first(), $itemTfIdf->first(), $item->id);
            Log::info("=== END Processing Recommendation for Attraction ID: {$item->id} - Cosine Similarity: {$similarity} ===");
            return [
                'attraction_id' => $item->id,
                'similarity'    => $similarity,
            ];
        })->sortByDesc('similarity')->take(5);
    }

    public function handle()
    {
        $attraction = TouristAttraction::findOrFail($this->attractionId);
        $allAttractions = TouristAttraction::where('id', '!=', $this->attractionId)->get();
        
        $recommendations = $this->calculateRecommendations($attraction, $allAttractions)
            ->map(function ($recommendation) {
                return [
                    'attraction_id' => $recommendation['attraction_id'],
                    'similarity'    => $recommendation['similarity']
                ];
            });

        Cache::put(
            "recommendations_for_attraction_{$this->attractionId}", 
            $recommendations, 
            now()->addDays(7)
        );
    }
}
