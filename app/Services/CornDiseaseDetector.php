<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use UnexpectedValueException;
use Exception;

class CornDiseaseDetector
{
    /**
     * @return array{
     *     status: string,
     *     disease_class: ?string,
     *     disease_name: string,
     *     pathogen_latin: string,
     *     symptoms: string,
     *     treatments: array<int, string>,
     *     confidence: ?float
     * }
     *
     * @throws ConnectionException
     * @throws RequestException
     * @throws UnexpectedValueException
     */
    public function detect(UploadedFile $image): array
    {
        // 1. Validasi apakah file benar-benar berhasil diunggah oleh server
        if (!$image->isValid()) {
            throw new Exception('File gagal diunggah oleh server. Periksa ukuran file atau konfigurasi upload PHP.');
        }

        // 2. Ambil path file (menggunakan getRealPath, jika gagal pakai getPathname)
        $path = $image->getRealPath();
        if ($path === false || $path === '') {
            $path = $image->getPathname();
        }

        // 3. Pastikan path tidak kosong sebelum dibaca
        if (empty($path) || !file_exists($path)) {
            throw new UnexpectedValueException('Path file kosong atau file tidak ditemukan. File mungkin terhapus sebelum diproses.');
        }

        // 4. Baca isi file
        $imageContents = file_get_contents($path);

        if ($imageContents === false) {
            throw new UnexpectedValueException('The uploaded image could not be read.');
        }

        $baseUrl = rtrim((string) config('services.ai.url', 'http://127.0.0.1:5001'), '/');
        $response = Http::timeout((int) config('services.ai.timeout', 120))
            ->attach('image', $imageContents, $image->getClientOriginalName())
            ->post($baseUrl.'/predict', [
                'conf' => (float) config('services.ai.inference_confidence', 0.25),
            ]);

        $response->throw();

        $payload = $response->json();

        if (
            ! is_array($payload)
            || ($payload['success'] ?? null) !== true
            || ! is_array($payload['detections'] ?? null)
        ) {
            throw new UnexpectedValueException('The AI service returned an invalid response.');
        }

        if ($payload['detections'] === []) {
            $healthyDisease = config('corn_diseases.healthy', []);

            return [
                'status' => 'healthy',
                'disease_class' => 'healthy',
                'disease_name' => $healthyDisease['indonesian_name'] ?? 'Tanaman Sehat',
                'pathogen_latin' => $healthyDisease['pathogen_latin'] ?? '—',
                'symptoms' => $healthyDisease['symptoms'] ?? 'Model tidak menemukan gejala penyakit yang dikenali pada foto ini.',
                'treatments' => $healthyDisease['treatments'] ?? [
                    'Pertahankan sanitasi lahan dan pola tanam yang baik.',
                    'Lakukan pemantauan rutin setiap beberapa hari.',
                    'Pastikan pemupukan berimbang dan irigasi cukup.',
                ],
                'confidence' => null,
            ];
        }

        $detections = array_values(array_filter(
            $payload['detections'],
            static fn (mixed $detection): bool => is_array($detection)
                && is_string($detection['class_name'] ?? null)
                && $detection['class_name'] !== ''
                && is_numeric($detection['confidence'] ?? null)
                && (float) $detection['confidence'] >= 0
                && (float) $detection['confidence'] <= 1,
        ));

        if ($detections === []) {
            throw new UnexpectedValueException('The AI service returned no valid detections.');
        }

        usort(
            $detections,
            static fn (array $first, array $second): int => (float) $second['confidence'] <=> (float) $first['confidence'],
        );

        $topDetection = $detections[0];
        $className = $topDetection['class_name'];
        $confidence = (float) $topDetection['confidence'];
        $minimumConfidence = (float) config('services.ai.minimum_confidence', 0.65);
        $disease = config('corn_diseases', [])[$className] ?? null;

        if (! is_array($disease)) {
            return [
                'status' => 'uncertain',
                'disease_class' => $className,
                'disease_name' => 'Kelas belum dikenali aplikasi',
                'pathogen_latin' => '—',
                'symptoms' => 'Model mengembalikan kelas yang belum memiliki keterangan penyakit di aplikasi. Hasil ini belum dapat dipastikan.',
                'treatments' => [
                    'Ambil foto ulang dengan fokus pada area gejala.',
                    'Minta pemeriksaan lanjutan dari petugas pertanian setempat.',
                ],
                'confidence' => round($confidence * 100, 2),
            ];
        }

        if ($confidence < $minimumConfidence) {
            return [
                'status' => 'uncertain',
                'disease_class' => $className,
                'disease_name' => 'Kandidat: '.$disease['indonesian_name'],
                'pathogen_latin' => $disease['pathogen_latin'],
                'symptoms' => 'Skor model berada di bawah ambang identifikasi '.round($minimumConfidence * 100).'%. Hasil ini belum cukup pasti untuk menjadi diagnosis.',
                'treatments' => [
                    'Ambil foto ulang dengan pencahayaan cukup dan area gejala terlihat jelas.',
                    'Konfirmasikan gejala dengan petugas pertanian sebelum melakukan tindakan pengendalian.',
                ],
                'confidence' => round($confidence * 100, 2),
            ];
        }

        return [
            'status' => $className === 'healthy' ? 'healthy' : 'infected',
            'disease_class' => $className,
            'disease_name' => $disease['indonesian_name'],
            'pathogen_latin' => $disease['pathogen_latin'],
            'symptoms' => $disease['symptoms'],
            'treatments' => $disease['treatments'],
            'confidence' => round($confidence * 100, 2),
        ];
    }
}