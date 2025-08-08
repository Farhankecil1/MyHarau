<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Bengkel;
use App\Models\ChatHistory;
use App\Models\BengkelReview;
use App\Services\ChatAIService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ChatBantuanController extends Controller
{
    protected $chatAIService;

    public function __construct(ChatAIService $chatAIService)
    {
        $this->chatAIService = $chatAIService;
    }

    // Database masalah kendaraan dan solusinya
    private $knowledgeBase = [
        'mesin mati' => [
            'jawaban' => 'Mesin mati mendadak bisa disebabkan oleh masalah bahan bakar, sistem pengapian, atau masalah listrik. Periksa bensin, busi, dan aki kendaraan Anda.',
            'kategori' => 'mesin',
            'tips' => [
                'Periksa indikator bensin, pastikan tangki tidak kosong',
                'Periksa kabel-kabel pada aki dan sistem pengapian',
                'Coba starter dengan dorongan jika memungkinkan'
            ]
        ],
        'aki lemah' => [
            'jawaban' => 'Aki lemah ditandai dengan starter yang lemah atau lampu yang redup. Sebaiknya lakukan pengisian ulang atau ganti dengan aki baru.',
            'kategori' => 'kelistrikan',
            'tips' => [
                'Gunakan jumper cable untuk sementara',
                'Cek umur aki, biasanya 2-3 tahun perlu penggantian',
                'Pastikan alternator berfungsi dengan baik'
            ]
        ],
        'rem blong' => [
            'jawaban' => 'Rem blong sangat berbahaya. Mungkin disebabkan kebocoran minyak rem atau keausan pada kampas rem. Segera kunjungi bengkel terdekat.',
            'kategori' => 'rem',
            'tips' => [
                'Gunakan rem tangan atau downshift untuk memperlambat kendaraan',
                'Hindari mengemudi dengan kecepatan tinggi',
                'Periksa level minyak rem secara rutin'
            ]
        ],
        'ban kempes' => [
            'jawaban' => 'Ban kempes bisa disebabkan oleh kebocoran atau kerusakan ban. Periksa adanya paku atau benda tajam, dan segera tambal atau ganti ban.',
            'kategori' => 'ban',
            'tips' => [
                'Gunakan ban cadangan sementara',
                'Periksa tekanan ban secara berkala',
                'Bawa pompa portable untuk situasi darurat'
            ]
        ],
        'radiator bocor' => [
            'jawaban' => 'Radiator bocor dapat menyebabkan mesin overheat. Tambahkan air radiator untuk sementara dan segera kunjungi bengkel untuk perbaikan.',
            'kategori' => 'pendingin',
            'tips' => [
                'Perhatikan indikator suhu mesin',
                'Hindari mengemudi jarak jauh dengan radiator bocor',
                'Tambahkan air secukupnya untuk situasi darurat'
            ]
        ],
        'transmisi rusak' => [
            'jawaban' => 'Masalah transmisi ditandai dengan perpindahan gigi yang kasar atau slip. Ini memerlukan diagnosis dan perbaikan oleh mekanik profesional.',
            'kategori' => 'transmisi',
            'tips' => [
                'Hindari akselerasi mendadak',
                'Perhatikan suara aneh saat perpindahan gigi',
                'Periksa level minyak transmisi'
            ]
        ],
        'ac tidak dingin' => [
            'jawaban' => 'AC tidak dingin bisa disebabkan oleh freon habis, kompresor rusak, atau filter kotor. Sebaiknya periksa ke bengkel khusus AC.',
            'kategori' => 'ac',
            'tips' => [
                'Bersihkan filter AC secara rutin',
                'Periksa kebocoran freon',
                'Pastikan kompresor AC berfungsi'
            ]
        ],
        'klakson tidak bunyi' => [
            'jawaban' => 'Klakson tidak bunyi biasanya disebabkan oleh sekering putus, relay rusak, atau klakson yang rusak. Periksa sekering terlebih dahulu.',
            'kategori' => 'kelistrikan',
            'tips' => [
                'Cek sekering di boks sekering',
                'Periksa kabel-kabel pada klakson',
                'Pastikan relay klakson berfungsi'
            ]
        ],
        'oli bocor' => [
            'jawaban' => 'Oli bocor bisa dilihat dari tetesan oli di bawah kendaraan. Ini bisa dari seal yang rusak atau paking yang aus. Segera perbaiki untuk menghindari kerusakan mesin.',
            'kategori' => 'mesin',
            'tips' => [
                'Periksa level oli secara rutin',
                'Perhatikan tetesan cairan di bawah kendaraan',
                'Jangan mengemudi jarak jauh jika oli terus berkurang'
            ]
        ],
        'kopling keras' => [
            'jawaban' => 'Kopling keras bisa disebabkan oleh master kopling bermasalah atau release bearing aus. Ini memerlukan penyetelan atau penggantian komponen.',
            'kategori' => 'transmisi',
            'tips' => [
                'Periksa minyak kopling',
                'Hindari menahan kopling terlalu lama',
                'Periksa kabel atau sistem hidrolik kopling'
            ]
        ],
        'mobil terasa goyang' => [
            'jawaban' => 'Mobil goyang atau tidak stabil bisa disebabkan oleh masalah pada sistem suspensi, shock absorber aus, atau masalah pada roda/ban.',
            'kategori' => 'suspensi',
            'tips' => [
                'Periksa kondisi shock absorber',
                'Cek keseimbangan roda (balancing)',
                'Pastikan tekanan ban merata'
            ]
        ],
        'lampu mati' => [
            'jawaban' => 'Lampu yang tidak menyala bisa disebabkan oleh bohlam putus, sekering rusak, atau masalah pada sistem kelistrikan kendaraan.',
            'kategori' => 'kelistrikan',
            'tips' => [
                'Periksa sekring terlebih dahulu',
                'Cek kondisi bohlam lampu',
                'Periksa koneksi kabel pada lampu'
            ]
        ],
        'mesin overheat' => [
            'jawaban' => 'Mesin terlalu panas biasanya disebabkan oleh masalah pada sistem pendingin, radiator tersumbat, kipas tidak berfungsi, atau kebocoran.',
            'kategori' => 'pendingin',
            'tips' => [
                'Matikan AC dan buka kap mesin untuk mendinginkan',
                'Periksa level air radiator',
                'Pastikan kipas radiator berfungsi'
            ]
        ],
        'knalpot berasap' => [
            'jawaban' => 'Knalpot mengeluarkan asap berlebih bisa menandakan masalah pada pembakaran, ring piston aus, atau konsumsi oli berlebihan.',
            'kategori' => 'mesin',
            'tips' => [
                'Perhatikan warna asap (putih, hitam, atau biru)',
                'Periksa level dan kualitas oli',
                'Lakukan tune up mesin'
            ]
        ],
        'stir berat' => [
            'jawaban' => 'Kemudi terasa berat bisa disebabkan oleh masalah power steering, kurangnya minyak power steering, atau kerusakan pada sistem kemudi.',
            'kategori' => 'kemudi',
            'tips' => [
                'Periksa level minyak power steering',
                'Perhatikan suara dengung saat memutar stir',
                'Periksa kondisi belt power steering'
            ]
        ]
    ];

    public function index()
    {
        // Ambil data bengkel dari database dan pastikan data terisi
        $bengkels = Bengkel::all();
        $chatHistories = [];
        
        // Log jumlah bengkel untuk debug
        Log::info('Jumlah bengkel yang ditemukan: ' . $bengkels->count());
        
        // Jika user sudah login, ambil riwayat chat-nya
        if (Auth::check()) {
            $chatHistories = ChatHistory::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        }
        
        // Tambahkan data bengkel serialized untuk JavaScript
        $bengkelsJson = $bengkels->map(function($bengkel) {
            return [
                'id' => $bengkel->id,
                'name' => $bengkel->name,
                'address' => $bengkel->address,
                'latitude' => (float)$bengkel->latitude,
                'longitude' => (float)$bengkel->longitude,
                'phone' => $bengkel->phone,
                'opening_hours' => $bengkel->opening_hours,
                'specialization' => $bengkel->specialization,
                'rating' => $bengkel->reviews()->avg('rating') ?: 0
            ];
        });
        
        return view('bantuan.chat', compact('bengkels', 'chatHistories', 'bengkelsJson'));
    }

    public function sendMessage(Request $request)
    {
        try {
            $userMessage = strtolower($request->message);
            $answer = null;
            $tips = [];
            $bengkels = [];
            $category = null;
            $relatedProblems = [];

            // Cari jawaban berdasarkan kata kunci
            foreach ($this->knowledgeBase as $keyword => $data) {
                if (strpos($userMessage, $keyword) !== false) {
                    $answer = $data['jawaban'];
                    $category = $data['kategori'];
                    $tips = $data['tips'] ?? [];
                    
                    // Cari masalah terkait
                    foreach ($this->knowledgeBase as $k => $v) {
                        if ($k != $keyword && $v['kategori'] == $category) {
                            $relatedProblems[] = $k;
                        }
                    }
                    
                    // Batasi masalah terkait hanya 3
                    $relatedProblems = array_slice($relatedProblems, 0, 3);
                    break;
                }
            }

            // Jika tidak ada jawaban spesifik, gunakan AI untuk menjawab
            if (!$answer) {
                // Gunakan service AI untuk menganalisis pesan
                $aiResponse = $this->chatAIService->analyzeMessage($userMessage);
                
                $answer = $aiResponse['answer'];
                $category = $aiResponse['category'] ?? null;
            }
            
            // Cari bengkel yang sesuai dengan kategori masalah
            $bengkelQuery = Bengkel::query();
            
            if ($category) {
                $bengkelQuery->where(function($query) use ($category) {
                    $query->where('specialization', 'like', '%' . $category . '%')
                          ->orWhere('specialization', 'umum');
                });
            }
            
            $bengkels = $bengkelQuery->get();
            
            // Tambahkan rating ke setiap bengkel
            $bengkels = $bengkels->map(function($bengkel) {
                $avgRating = $bengkel->reviews()->avg('rating') ?: 0;
                $bengkel->rating = round($avgRating, 1);
                return $bengkel;
            });
            
            // Log untuk debugging
            Log::info('Bengkel yang ditemukan: ' . $bengkels->count());
            Log::info('Kategori masalah: ' . $category);

            // Simpan percakapan ke database
            $chatHistory = ChatHistory::create([
                'user_id' => auth()->id() ?? 0,
                'message' => $request->message,
                'response' => $answer,
                'category' => $category
            ]);

            return response()->json([
                'message' => $answer,
                'tips' => $tips,
                'bengkels' => $bengkels,
                'category' => $category,
                'related_problems' => $relatedProblems,
                'chat_id' => $chatHistory->id
            ]);
        } catch (\Exception $e) {
            Log::error('Error in sendMessage: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function getBengkelDetails($id)
    {
        try {
            $bengkel = Bengkel::with('reviews')->findOrFail($id);
            
            // Tambahkan rating rata-rata
            $bengkel->rating = $bengkel->reviews()->avg('rating') ?: 0;
            
            return response()->json([
                'bengkel' => $bengkel
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getBengkelDetails: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Bengkel tidak ditemukan'
            ], 404);
        }
    }
    
    public function submitBengkelReview(Request $request)
    {
        try {
            $request->validate([
                'bengkel_id' => 'required|exists:bengkels,id',
                'rating' => 'required|integer|min:1|max:5',
                'comment' => 'nullable|string|max:500'
            ]);
            
            $review = BengkelReview::create([
                'bengkel_id' => $request->bengkel_id,
                'user_id' => auth()->id() ?? 0,
                'rating' => $request->rating,
                'comment' => $request->comment
            ]);
            
            // Hitung ulang rata-rata rating
            $bengkel = Bengkel::find($request->bengkel_id);
            $avgRating = $bengkel->reviews()->avg('rating');
            
            return response()->json([
                'success' => true,
                'review' => $review,
                'average_rating' => round($avgRating, 1)
            ]);
        } catch (\Exception $e) {
            Log::error('Error in submitBengkelReview: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Gagal menyimpan ulasan'
            ], 500);
        }
    }
    
    public function getChatHistory()
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }
        
        $chatHistories = ChatHistory::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();
            
        return response()->json([
            'success' => true,
            'histories' => $chatHistories
        ]);
    }
    
    public function deleteMessage($id)
    {
        try {
            $chatHistory = ChatHistory::findOrFail($id);
            
            // Periksa kepemilikan chat
            if (!Auth::check() || (Auth::id() !== $chatHistory->user_id && $chatHistory->user_id !== 0)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 403);
            }
            
            $chatHistory->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Chat history deleted'
            ]);
        } catch (\Exception $e) {
            Log::error('Error in deleteMessage: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Gagal menghapus riwayat chat'
            ], 500);
        }
    }
    
    // Tambahkan method untuk mendapatkan semua bengkel
    public function getAllBengkels()
    {
        try {
            $bengkels = Bengkel::all()->map(function($bengkel) {
                $avgRating = $bengkel->reviews()->avg('rating') ?: 0;
                $bengkel->rating = round($avgRating, 1);
                return $bengkel;
            });
            
            return response()->json([
                'success' => true,
                'bengkels' => $bengkels
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getAllBengkels: ' . $e->getMessage());
            return response()->json([
                'error' => true,
                'message' => 'Gagal mengambil data bengkel'
            ], 500);
        }
    }
}