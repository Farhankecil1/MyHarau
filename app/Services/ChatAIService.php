<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatAIService
{
    /**
     * Menganalisis pesan pengguna dan memberikan respons terotomasi
     * 
     * @param string $message
     * @return array
     */
    public function analyzeMessage($message)
    {
        // Simulasi respons AI untuk masalah kendaraan yang tidak ada di database
        // Dalam implementasi nyata, ini akan terhubung ke API AI seperti OpenAI
        
        $message = strtolower($message);
        
        // Cari kata kunci untuk menentukan kategori
        $categories = [
            'mesin' => ['mesin', 'oli', 'knalpot', 'bunyi', 'suara', 'bahan bakar', 'bensin', 'solar', 'tenaga'],
            'kelistrikan' => ['aki', 'listrik', 'lampu', 'sekering', 'sensor', 'indikator', 'dashboard', 'starter'],
            'rem' => ['rem', 'abs', 'pedal', 'cakram', 'tromol', 'kanvas'],
            'ban' => ['ban', 'roda', 'kempes', 'pecah', 'bocor', 'velg', 'pelek'],
            'pendingin' => ['radiator', 'coolant', 'air', 'panas', 'overheat', 'kipas'],
            'transmisi' => ['transmisi', 'kopling', 'gigi', 'persneling', 'matic', 'cvt', 'at', 'mt'],
            'ac' => ['ac', 'pendingin', 'freon', 'blower', 'kondensor', 'dingin'],
            'suspensi' => ['suspensi', 'shock', 'per', 'guncangan', 'goyang', 'oleng', 'stabil'],
            'kemudi' => ['kemudi', 'stir', 'power steering', 'setir', 'berat', 'kendali'],
        ];
        
        $selectedCategory = null;
        foreach ($categories as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    $selectedCategory = $category;
                    break 2;
                }
            }
        }
        
        // Jika tidak ada kategori yang terdeteksi
        if (!$selectedCategory) {
            return [
                'answer' => "Maaf, saya belum bisa memahami masalah kendaraan Anda. Silakan jelaskan lebih detail tentang masalah yang Anda alami. Contoh: 'Mesin mobil saya mati mendadak' atau 'AC mobil saya tidak dingin'.",
                'category' => null
            ];
        }
        
        // Jawaban berdasarkan kategori
        $answers = [
            'mesin' => "Dari analisis masalah Anda, sepertinya ada masalah pada mesin kendaraan. Beberapa penyebab umum bisa termasuk: masalah bahan bakar, sistem pengapian, komponen mesin aus, atau masalah pada sistem kelistrikan mesin. Sebaiknya lakukan pemeriksaan di bengkel terdekat untuk diagnosis lebih akurat.",
            'kelistrikan' => "Dari informasi yang Anda berikan, sepertinya kendaraan Anda mengalami masalah kelistrikan. Ini bisa disebabkan oleh aki lemah, sekering putus, kabel lepas, atau komponen elektronik yang rusak. Periksa kondisi aki dan sekering terlebih dahulu sebelum membawa ke bengkel.",
            'rem' => "Berdasarkan keluhan Anda, sepertinya ada masalah pada sistem pengereman. Hal ini bisa disebabkan oleh minyak rem berkurang, kebocoran pada sistem rem, kanvas rem aus, atau masalah di master rem. Masalah rem sebaiknya segera diperiksa karena berhubungan dengan keselamatan.",
            'ban' => "Dari informasi yang Anda sampaikan, sepertinya ada masalah dengan ban kendaraan Anda. Periksa tekanan angin, kondisi fisik ban (apakah ada kebocoran atau kerusakan), serta kondisi velg. Perhatikan juga keausan ban yang tidak merata yang bisa mengindikasikan masalah spooring & balancing.",
            'pendingin' => "Sepertinya kendaraan Anda mengalami masalah pada sistem pendingin. Hal ini bisa disebabkan oleh kebocoran radiator, tutup radiator rusak, pompa air rusak, atau termostat bermasalah. Perhatikan suhu mesin dan hindari berkendara jarak jauh bila suhu mesin di atas normal.",
            'transmisi' => "Berdasarkan keluhan Anda, sepertinya ada masalah pada sistem transmisi. Periksa level minyak transmisi, mungkin ada kebocoran atau kerusakan pada komponen transmisi seperti kopling, syncromesh, atau torsi konverter (untuk transmisi otomatis).",
            'ac' => "Dari informasi yang Anda berikan, sepertinya ada masalah pada sistem AC kendaraan. Hal ini bisa disebabkan oleh freon yang habis/bocor, kompresor AC rusak, kondensor kotor, atau filter kabin yang tersumbat. Sebaiknya periksa ke bengkel khusus AC mobil.",
            'suspensi' => "Berdasarkan keluhan Anda, sepertinya ada masalah pada sistem suspensi. Periksa kondisi shock absorber, per, ball joint, atau bushing. Masalah suspensi dapat mempengaruhi kenyamanan dan stabilitas berkendara.",
            'kemudi' => "Dari apa yang Anda jelaskan, sepertinya ada masalah pada sistem kemudi. Hal ini bisa disebabkan oleh minyak power steering berkurang, pompa power steering rusak, atau ada keausan pada komponen kemudi seperti tie rod atau rack and pinion.",
        ];
        
        return [
            'answer' => $answers[$selectedCategory],
            'category' => $selectedCategory
        ];
    }
}