<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Faq::truncate();

        Faq::insert(     
            [
                'question'    => 'Where can I subscribe to your newsletter?',
                'answer'      => 'We often send out our newsletter with news and great offers. We will never disclose your data to third parties and you can unsubscribe from the newsletter at any time.',
                'created_at'  => utcTime(),
            ]
        );
        Faq::insert(     
            [
                'question'    => 'Can I reserve a magazine?',
                'answer'      => 'No, this isn’t possible. We want all of our magazines to be available for all customers. So you have to order the magazine in our online shop.',
                'created_at'  => utcTime(),
            ]
        );
        Faq::insert(     
            [
                'question'    => 'Do you accept orders via Phone or E-mail?',
                'answer'      => 'No, we do not take orders via Phone, E-mail or Social Media. Please order on our platform.',
                'created_at'  => utcTime(),
            ]
        );
    }
}
