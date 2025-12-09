<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Historico;

use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\ConnectionSettings;


class MqttSubscribe extends Command
{
    protected $signature = 'mqtt:subscribe';
    protected $description = 'Subscribe to HiveMQ topic and store floats in historico table';

    public function handle()
    {
        $server   = env('MQTT_HOST');
        $port     = env('MQTT_PORT');
        $clientId = env('MQTT_CLIENT_ID') . '-' . uniqid();
        $username = env('MQTT_AUTH_USERNAME');
        $password = env('MQTT_AUTH_PASSWORD');
        $topic    = "fromArduino";

        $mqtt = new MqttClient($server, $port, $clientId);

        $settings = (new ConnectionSettings)
            ->setUsername($username)
            ->setPassword($password)
            ->setUseTls(true)
            ->setKeepAliveInterval(60);

        $mqtt->connect($settings, true);

        $mqtt->subscribe($topic, function (string $topic, string $message) {
            $temp = (float) $message;

            //Vamos ignorar as mensagenzinhas sacaninhas de erros chatinhos, é meu aniversário uhul!!!!
            if($temp === -127.0 || $temp === 85.0){
                return;
            }

            Historico::create([
                'temperatura' => (float) $message,
            ]);
        });

        // Keep listening
        $mqtt->loop(true);
        $mqtt->disconnect();
    }
}
