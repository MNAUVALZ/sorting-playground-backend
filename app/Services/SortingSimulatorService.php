<?php

namespace App\Services;

class SortingSimulatorService
{
    /**
     * Menghasilkan langkah-langkah animasi berdasarkan algoritma yang dipilih
     */
    public function generateSteps(string $algorithm, array $array): array
    {
        return match ($algorithm) {
            'bubble', 'bubble-sort' => $this->bubbleSort($array),
            'selection', 'selection-sort' => $this->selectionSort($array),
            'insertion', 'insertion-sort' => $this->insertionSort($array),
            'quick', 'quick-sort' => $this->quickSort($array),
            default => $this->bubbleSort($array),
        };
    }

    private function bubbleSort(array $arr): array
    {
        $steps = [];
        $n = count($arr);
        $sorted = [];

        for ($i = 0; $i < $n; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                // Langkah membandingkan
                $steps[] = [
                    'array' => $arr,
                    'comparing' => [$j, $j + 1],
                    'swapping' => [],
                    'sorted' => $sorted,
                    'explanation' => "Membandingkan elemen {$arr[$j]} dan {$arr[$j + 1]}...",
                ];

                if ($arr[$j] > $arr[$j + 1]) {
                    // Tukar posisi
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;

                    $steps[] = [
                        'array' => $arr,
                        'comparing' => [],
                        'swapping' => [$j, $j + 1],
                        'sorted' => $sorted,
                        'explanation' => "Karena {$arr[$j+1]} < {$arr[$j]}, posisi ditukar!",
                    ];
                }
            }
            $sorted[] = $n - 1 - $i;
        }

        $steps[] = [
            'array' => $arr,
            'comparing' => [],
            'swapping' => [],
            'sorted' => range(0, $n - 1),
            'explanation' => "Selesai! Seluruh data array telah berhasil diurutkan.",
        ];

        return $steps;
    }

    private function selectionSort(array $arr): array
    {
        $steps = [];
        $n = count($arr);
        $sorted = [];

        for ($i = 0; $i < $n - 1; $i++) {
            $minIdx = $i;
            for ($j = $i + 1; $j < $n; $j++) {
                $steps[] = [
                    'array' => $arr,
                    'comparing' => [$minIdx, $j],
                    'swapping' => [],
                    'sorted' => $sorted,
                    'explanation' => "Mencari nilai terkecil: membandingkan {$arr[$minIdx]} dan {$arr[$j]}...",
                ];

                if ($arr[$j] < $arr[$minIdx]) {
                    $minIdx = $j;
                }
            }

            if ($minIdx !== $i) {
                $temp = $arr[$i];
                $arr[$i] = $arr[$minIdx];
                $arr[$minIdx] = $temp;

                $steps[] = [
                    'array' => $arr,
                    'comparing' => [],
                    'swapping' => [$i, $minIdx],
                    'sorted' => $sorted,
                    'explanation' => "Nilai terkecil ({$arr[$i]}) ditukar ke posisi depan (indeks ke-{$i}).",
                ];
            }
            $sorted[] = $i;
        }
        $sorted[] = $n - 1;

        $steps[] = [
            'array' => $arr,
            'comparing' => [],
            'swapping' => [],
            'sorted' => range(0, $n - 1),
            'explanation' => "Selesai! Seluruh data array telah berhasil diurutkan.",
        ];

        return $steps;
    }

    private function insertionSort(array $arr): array
    {
        $steps = [];
        $n = count($arr);
        $sorted = [0];

        for ($i = 1; $i < $n; $i++) {
            $key = $arr[$i];
            $j = $i - 1;

            $steps[] = [
                'array' => $arr,
                'comparing' => [$i],
                'swapping' => [],
                'sorted' => $sorted,
                'explanation' => "Mengambil elemen {$key} untuk disisipkan ke posisi yang tepat...",
            ];

            while ($j >= 0 && $arr[$j] > $key) {
                $steps[] = [
                    'array' => $arr,
                    'comparing' => [$j, $j + 1],
                    'swapping' => [],
                    'sorted' => $sorted,
                    'explanation' => "{$arr[$j]} > {$key}, menggeser {$arr[$j]} ke kanan.",
                ];

                $arr[$j + 1] = $arr[$j];
                $j--;
            }
            $arr[$j + 1] = $key;
            $sorted[] = $i;

            $steps[] = [
                'array' => $arr,
                'comparing' => [],
                'swapping' => [$j + 1],
                'sorted' => $sorted,
                'explanation' => "Elemen {$key} berhasil disisipkan di indeks ke-" . ($j + 1) . ".",
            ];
        }

        $steps[] = [
            'array' => $arr,
            'comparing' => [],
            'swapping' => [],
            'sorted' => range(0, $n - 1),
            'explanation' => "Selesai! Seluruh data array telah berhasil diurutkan.",
        ];

        return $steps;
    }

    private function quickSort(array $arr): array
    {
        $steps = [];
        $n = count($arr);
        $sorted = [];

        $this->quickSortRecursive($arr, 0, $n - 1, $steps, $sorted);

        $steps[] = [
            'array' => $arr,
            'comparing' => [],
            'swapping' => [],
            'sorted' => range(0, $n - 1),
            'explanation' => "Selesai! Seluruh data array telah berhasil diurutkan dengan Quick Sort.",
        ];

        return $steps;
    }

    private function quickSortRecursive(array &$arr, int $low, int $high, array &$steps, array &$sorted): void
    {
        if ($low < $high) {
            $pi = $this->partition($arr, $low, $high, $steps, $sorted);
            $sorted[] = $pi;
            $this->quickSortRecursive($arr, $low, $pi - 1, $steps, $sorted);
            $this->quickSortRecursive($arr, $pi + 1, $high, $steps, $sorted);
        } elseif ($low === $high && !in_array($low, $sorted)) {
            $sorted[] = $low;
        }
    }

    private function partition(array &$arr, int $low, int $high, array &$steps, array &$sorted): int
    {
        $pivot = $arr[$high];
        $i = ($low - 1);

        $steps[] = [
            'array' => $arr,
            'comparing' => [$high],
            'swapping' => [],
            'sorted' => $sorted,
            'explanation' => "Memilih elemen paling kanan ({$pivot}) sebagai Pivot.",
        ];

        for ($j = $low; $j <= $high - 1; $j++) {
            $steps[] = [
                'array' => $arr,
                'comparing' => [$j, $high],
                'swapping' => [],
                'sorted' => $sorted,
                'explanation' => "Membandingkan {$arr[$j]} dengan Pivot {$pivot}...",
            ];

            if ($arr[$j] < $pivot) {
                $i++;
                $temp = $arr[$i];
                $arr[$i] = $arr[$j];
                $arr[$j] = $temp;

                if ($i !== $j) {
                    $steps[] = [
                        'array' => $arr,
                        'comparing' => [],
                        'swapping' => [$i, $j],
                        'sorted' => $sorted,
                        'explanation' => "{$arr[$i]} < Pivot, tukar posisi ke daerah kiri.",
                    ];
                }
            }
        }
        $temp = $arr[$i + 1];
        $arr[$i + 1] = $arr[$high];
        $arr[$high] = $temp;

        $steps[] = [
            'array' => $arr,
            'comparing' => [],
            'swapping' => [$i + 1, $high],
            'sorted' => array_merge($sorted, [$i + 1]),
            'explanation' => "Menempatkan Pivot {$pivot} ke posisi finalnya di indeks ke-" . ($i + 1) . ".",
        ];

        return ($i + 1);
    }
}