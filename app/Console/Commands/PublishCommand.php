<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

class PublishCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rabbitmq:publish';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     * @throws \Exception
     */
    public function handle()
    {
        $connection = new AMQPStreamConnection('localhost', 5672, 'guest', 'guest');
        $channel = $connection->channel();
        $channel->queue_declare('hello', false, true, false, false);
        $str = 'abcdefghijklmnopqrstuvwxyz';
        $shuffled = substr(str_shuffle($str), 0, 6);
        $shuffled2 = substr(str_shuffle($str), 0, 4);
        $msg_arr = [
            'email' => "{$shuffled}@{$shuffled2}.ru",
            'message' => 'Quam semper nonummy dictumst magna bibendum aptent tellus consequat volutpat ligula eget quisque ultricies amet ante purus integer pretium per platea montes libero.'
        ];
        $msg = new AMQPMessage(json_encode($msg_arr));
        $channel->basic_publish($msg, '', 'hello');
        echo "Successfully!'\n";
        $channel->close();
        $connection->close();
    }
}
