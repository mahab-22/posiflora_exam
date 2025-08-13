<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Mockery\Exception;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use App\Models\Notification;

class ConsumerCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rabbitmq:consume';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $connection = new AMQPStreamConnection('localhost', 5672, 'guest', 'guest');
        $channel = $connection->channel();

        $channel->queue_declare('hello', false, true, false, false);

        echo " [*] Waiting for messages. To exit press CTRL+C\n";
        $callback = function (AMQPMessage $msg) {
            $decoded = json_decode($msg->getBody(), true);
            if (is_array($decoded)) {
                if ($decoded['email'] !== null && $decoded['message'] !== null) {
                    Notification::query()->create([
                        'email' => $decoded['email'],
                        'message' => $decoded['message']
                    ]);
                    echo 'Received ', $msg->getBody(), "\n";
                } else {
                    echo 'Error -', $msg->getBody(), "\n";
                }
            }
        };

        $channel->basic_consume('hello', '', false, true, false, false, $callback);
        try {
            $channel->consume();
        } catch (Exception $exception) {
            echo $exception->getMessage();
        }
    }
}
