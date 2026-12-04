<?php

namespace App\Http\Controllers;

use App\Agents\SearchAgent;
use Exception;
use Illuminate\Http\Request;
use NeuronAI\Chat\Messages\Message;
use NeuronAI\Chat\Messages\UserMessage;

class DemoController extends Controller
{
    public function index(Request $request)
    {
        $data = [
            'reponse' => null,
        ];

        if ($request->isMethod(Request::METHOD_POST)) {
            $data['request'] = $request->all();

            try {
                $data['message'] = new UserMessage($data['request']['company_name']);
                $data['agent'] = SearchAgent::make();

                $data['response'] = $data['agent']->chat([
                    $data['message'],

                    new Message("user", "Hi, I work for a company called LaravelAI."),
                    new Message("assistant", "Hi! How can I assist you today?"),
                    new Message("user", "What's the name of the company I work for?"),
                ])->getContent();
            } catch (Exception $exception) {
                $data['error'] = $exception->getMessage();
            }

            dd($data);
        }

        if (function_exists('dump')):
            dump(@compact('data'));
        endif;

        return view('Demo.index', [] + @compact('data'));
    }

    public function update(Request $request)
    {
        return view('Demo.index', []);
    }
}
