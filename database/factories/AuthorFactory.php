<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Author;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Author>
 */
final class AuthorFactory extends Factory
{
    protected $model = Author::class;

    /**
     * @var array<int, array{en:string,bn:string}>
     */
    private array $firstNames = [
        ['en' => 'Abdullah', 'bn' => 'আব্দুল্লাহ'],
        ['en' => 'Muhammad', 'bn' => 'মুহাম্মদ'],
        ['en' => 'Ahmad', 'bn' => 'আহমাদ'],
        ['en' => 'Mahmud', 'bn' => 'মাহমুদ'],
        ['en' => 'Hasan', 'bn' => 'হাসান'],
        ['en' => 'Hussain', 'bn' => 'হুসাইন'],
        ['en' => 'Ibrahim', 'bn' => 'ইবরাহিম'],
        ['en' => 'Yusuf', 'bn' => 'ইউসুফ'],
        ['en' => 'Khalid', 'bn' => 'খালিদ'],
        ['en' => 'Tariq', 'bn' => 'তারিক'],
        ['en' => 'Zaid', 'bn' => 'যায়েদ'],
        ['en' => 'Omar', 'bn' => 'উমর'],
        ['en' => 'Salman', 'bn' => 'সালমান'],
        ['en' => 'Fahim', 'bn' => 'ফাহিম'],
        ['en' => 'Rashid', 'bn' => 'রাশিদ'],
        ['en' => 'Saif', 'bn' => 'সাইফ'],
        ['en' => 'Imran', 'bn' => 'ইমরান'],
        ['en' => 'Farhan', 'bn' => 'ফারহান'],
        ['en' => 'Nayeem', 'bn' => 'নাঈম'],
        ['en' => 'Shafiq', 'bn' => 'শফিক'],
        ['en' => 'Amina', 'bn' => 'আমিনা'],
        ['en' => 'Fatima', 'bn' => 'ফাতিমা'],
        ['en' => 'Maryam', 'bn' => 'মারইয়াম'],
        ['en' => 'Ayesha', 'bn' => 'আয়েশা'],
        ['en' => 'Sumaiya', 'bn' => 'সুমাইয়া'],
        ['en' => 'Nusrat', 'bn' => 'নুসরাত'],
        ['en' => 'Samira', 'bn' => 'সামিরা'],
        ['en' => 'Rukaiya', 'bn' => 'রুকাইয়া'],
    ];

    /**
     * @var array<int, array{en:string,bn:string}>
     */
    private array $lastNames = [
        ['en' => 'Rahman', 'bn' => 'রহমান'],
        ['en' => 'Ahmed', 'bn' => 'আহমেদ'],
        ['en' => 'Hasan', 'bn' => 'হাসান'],
        ['en' => 'Karim', 'bn' => 'করিম'],
        ['en' => 'Haque', 'bn' => 'হক'],
        ['en' => 'Chowdhury', 'bn' => 'চৌধুরী'],
        ['en' => 'Siddiqi', 'bn' => 'সিদ্দিকী'],
        ['en' => 'Farooqi', 'bn' => 'ফারুকী'],
        ['en' => 'Mahmood', 'bn' => 'মাহমুদ'],
        ['en' => 'Usmani', 'bn' => 'উসমানী'],
        ['en' => 'Qasemi', 'bn' => 'কাসেমী'],
        ['en' => 'Madani', 'bn' => 'মাদানী'],
        ['en' => 'Nadwi', 'bn' => 'নদভী'],
        ['en' => 'Khan', 'bn' => 'খান'],
        ['en' => 'Kabir', 'bn' => 'কবির'],
        ['en' => 'Islam', 'bn' => 'ইসলাম'],
        ['en' => 'Hossain', 'bn' => 'হোসাইন'],
        ['en' => 'Alam', 'bn' => 'আলম'],
    ];

    /**
     * @var array<int, string>
     */
    private array $specialties = [
        'Islamic history and civilization',
        'Quranic studies and commentary',
        'Hadith and classical scholarship',
        'faith, spirituality and personal development',
        'history, society and contemporary thought',
        'family, parenting and education',
        'children’s literature and moral education',
        'biography and historical research',
        'economics and ethical finance',
        'philosophy and intellectual history',
        'leadership and character development',
        'comparative religion and theology',
        'literature, essays and cultural studies',
        'social reform and community development',
    ];

    /**
     * @var array<int, string>
     */
    private array $specialtiesBn = [
        'ইসলামী ইতিহাস ও সভ্যতা',
        'কুরআন গবেষণা ও তাফসীর',
        'হাদিস ও ধ্রুপদী ইসলামি জ্ঞানচর্চা',
        'ঈমান, আত্মশুদ্ধি ও ব্যক্তিত্ব উন্নয়ন',
        'ইতিহাস, সমাজ ও সমকালীন চিন্তা',
        'পরিবার, প্যারেন্টিং ও শিক্ষা',
        'শিশু-কিশোর সাহিত্য ও নৈতিক শিক্ষা',
        'জীবনী ও ঐতিহাসিক গবেষণা',
        'অর্থনীতি ও নৈতিক অর্থব্যবস্থা',
        'দর্শন ও বুদ্ধিবৃত্তিক ইতিহাস',
        'নেতৃত্ব ও চরিত্র গঠন',
        'তুলনামূলক ধর্মতত্ত্ব',
        'সাহিত্য, প্রবন্ধ ও সংস্কৃতি',
        'সামাজিক সংস্কার ও কমিউনিটি উন্নয়ন',
    ];

    public function definition(): array
    {
        $firstName = fake()->randomElement($this->firstNames);
        $lastName = fake()->randomElement($this->lastNames);

        $name = $firstName['en'] . ' ' . $lastName['en'];
        $nameBn = $firstName['bn'] . ' ' . $lastName['bn'];

        $uniqueSuffix = fake()->unique()->numerify('####');
        $slug = Str::slug($name) . '-' . $uniqueSuffix;

        $specialtyIndex = fake()->numberBetween(
            0,
            count($this->specialties) - 1
        );

        $birthDate = fake()->dateTimeBetween(
            '-82 years',
            '-30 years'
        );

        /*
         * Deterministic random portrait based on author slug.
         *
         * Same author keeps the same image URL.
         */
        $photoSeed = rawurlencode($slug);

        return [
            'name' => $name,
            'name_bn' => $nameBn,

            'slug' => $slug,

            'bio' => $this->englishBio(
                $name,
                $this->specialties[$specialtyIndex]
            ),

            'bio_bn' => $this->banglaBio(
                $nameBn,
                $this->specialtiesBn[$specialtyIndex]
            ),

            'photo' => "https://i.pravatar.cc/500?u={$photoSeed}",

            'website' => fake()->boolean(35)
                ? 'https://example.com/authors/' . $slug
                : null,

            'birth_date' => $birthDate,

            'death_date' => null,

            'country_code' => fake()->randomElement([
                'BD',
                'BD',
                'BD',
                'BD',
                'IN',
                'PK',
                'GB',
                'US',
                'CA',
                'MY',
            ]),

            'is_active' => true,
        ];
    }

    private function englishBio(
        string $name,
        string $specialty
    ): string {
        $templates = [
            "{$name} is an author and researcher known for work in {$specialty}. The author focuses on presenting carefully researched ideas in an accessible and engaging style for contemporary readers.",

            "{$name} writes primarily on {$specialty}. Years of reading, research and teaching experience have shaped a thoughtful writing style that combines classical scholarship with practical contemporary insight.",

            "{$name} is a writer, educator and researcher whose principal areas of interest include {$specialty}. The author's works seek to make serious subjects approachable without sacrificing intellectual depth.",

            "A respected contributor in the field of {$specialty}, {$name} is known for clear analysis, structured research and reader-friendly presentation. The author's books address both students and general readers.",

            "{$name} has developed a growing body of work around {$specialty}. The author's writing emphasizes reliable sources, balanced discussion and practical lessons relevant to modern life.",
        ];

        return fake()->randomElement($templates);
    }

    private function banglaBio(
        string $name,
        string $specialty
    ): string {
        $templates = [
            "{$name} একজন লেখক ও গবেষক। তাঁর লেখালেখির প্রধান ক্ষেত্র {$specialty}। গবেষণালব্ধ বিষয়কে সহজ, সাবলীল ও পাঠকবান্ধব ভাষায় উপস্থাপন করা তাঁর লেখার অন্যতম বৈশিষ্ট্য।",

            "{$name} দীর্ঘদিন ধরে {$specialty} নিয়ে পড়াশোনা, গবেষণা ও লেখালেখি করছেন। ধ্রুপদী জ্ঞান এবং সমকালীন বাস্তবতার সমন্বয়ে গুরুত্বপূর্ণ বিষয়গুলো পাঠকের কাছে সহজভাবে তুলে ধরেন তিনি।",

            "{$name} একজন লেখক, শিক্ষক ও গবেষক। {$specialty} তাঁর বিশেষ আগ্রহের ক্ষেত্র। গভীর বিষয়কে সহজ ভাষায় ব্যাখ্যা এবং বাস্তব জীবনের সঙ্গে তার সম্পর্ক তুলে ধরা তাঁর রচনার উল্লেখযোগ্য বৈশিষ্ট্য।",

            "{$specialty} বিষয়ে {$name} পরিচিত একটি লেখক নাম। তথ্যনির্ভর আলোচনা, ভারসাম্যপূর্ণ বিশ্লেষণ এবং সুন্দর উপস্থাপনার কারণে তাঁর লেখা শিক্ষার্থী ও সাধারণ পাঠক উভয়ের জন্য উপযোগী।",

            "{$name} মূলত {$specialty} নিয়ে লেখালেখি করেন। নির্ভরযোগ্য উৎস, বিশ্লেষণধর্মী আলোচনা এবং জীবনঘনিষ্ঠ শিক্ষার সমন্বয় তাঁর বইগুলোকে পাঠকের কাছে গ্রহণযোগ্য করে তুলেছে।",
        ];

        return fake()->randomElement($templates);
    }
}