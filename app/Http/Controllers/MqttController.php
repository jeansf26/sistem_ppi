<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PhpMqtt\Client\Facades\MQTT;

class MqttController extends Controller
{
    public function sendMessage(Request $request)
    {
        $message = $request->input('message', 'Default message');
        MQTT::publish('fromLaravel', $message);

        return response()->json(['status' => 'Mensagem enviada com sucesso.']);
    }
}
