<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Answer;

class AskApi extends Command
{
    
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:ask-api';
    private $api_url_json = 'http://ip-api.com/json/';
    private $api_url_php= 'http://ip-api.com/php/';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gets answer from the api';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $n2 = rand(1, 254);
        $n3 = rand(1, 254);
        $n4 = rand(1, 254);
        $ip = "185.{$n2}.{$n3}.{$n4}";
        $url = $this->api_url_json . $ip;
        $api_answer = file_get_contents($url);
        echo $api_answer;
        $answer = Answer::create([
            'api_answer' => $api_answer,
        ]);



    }
}
