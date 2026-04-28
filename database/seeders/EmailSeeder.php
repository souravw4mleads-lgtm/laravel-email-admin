<?php

namespace Database\Seeders;

use App\Models\Email;
use Illuminate\Database\Seeder;

class EmailSeeder extends Seeder
{
    public function run(): void
    {
        $prefixes = [
            'jovial', 'boring', 'hungry', 'small', 'clever', 'evil', 'stupefied',
            'reverent', 'lonely', 'determined', 'affectionate', 'compassionate',
            'focused', 'amazing', 'bold', 'charming', 'cool', 'dazzling',
            'dreamy', 'eager', 'elastic', 'elegant', 'epic', 'fervent',
            'flamboyant', 'friendly', 'gallant', 'gifted', 'goofy', 'gracious',
            'happy', 'hardcore', 'hopeful', 'inspiring', 'intelligent', 'keen',
            'kind', 'laughing', 'loving', 'lucid', 'magical', 'modest',
            'mystifying', 'naughty', 'nervous', 'nice', 'nifty', 'nostalgic',
            'objective', 'optimistic', 'peaceful', 'pedantic', 'pensive',
            'practical', 'priceless', 'quirky', 'recursing', 'relaxed',
            'romantic', 'sad', 'serene', 'sharp', 'silly', 'sleepy',
            'stoic', 'strange', 'suspicious', 'sweet', 'tender', 'thirsty',
            'trusting', 'unruffled', 'upbeat', 'vibrant', 'vigilant', 'vigorous',
            'wonderful', 'wizardly', 'xenodochial', 'youthful', 'zealous',
        ];

        $scientists = [
            'engelbart', 'ardinghelli', 'ptolemy', 'hypatia', 'noether',
            'williams', 'poitras', 'brattain', 'fermi', 'hamilton',
            'cori', 'nightingale', 'kare', 'borg', 'curie', 'darwin',
            'einstein', 'feynman', 'galileo', 'hawking', 'turing',
            'lovelace', 'tesla', 'newton', 'bohr', 'heisenberg',
            'planck', 'dirac', 'faraday', 'maxwell', 'pauli',
            'schrodinger', 'wozniak', 'babbage', 'bell', 'bernoulli',
            'blackwell', 'brahmagupta', 'chandrasekhar', 'chatelet',
            'colden', 'diffie', 'dijkstra', 'driscoll', 'dubinsky',
            'easley', 'edison', 'elion', 'euler', 'franklin',
        ];

        $separators = ['.', '-', '_', '=', '^', '?', '*'];

        $count = 0;
        $target = 75000;

        while ($count < $target) {
            $batch = [];
            $batchSize = min(1000, $target - $count);

            for ($i = 0; $i < $batchSize; $i++) {
                $prefix = $prefixes[array_rand($prefixes)];
                $scientist = $scientists[array_rand($scientists)];
                $separator = $separators[array_rand($separators)];
                $emailAddress = $prefix . $separator . $scientist . '@xitroo.com';

                $suffix = $count + $i;
                if ($suffix > 0) {
                    $emailAddress = $prefix . $separator . $scientist . $suffix . '@xitroo.com';
                }

                $batch[] = [
                    'email' => $emailAddress,
                    'has_email' => rand(0, 100) < 5,
                    'has_reddit' => rand(0, 100) < 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            Email::insert($batch);
            $count += $batchSize;
        }
    }
}
