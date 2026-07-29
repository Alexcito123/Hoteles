<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotResponse;
use Illuminate\Http\Request;

class ChatbotResponseController extends Controller
{
    public function index()
    {
        $responses = ChatbotResponse::orderBy('order')->paginate(20);
        return view('admin.chatbot-responses.index', compact('responses'));
    }

    public function create()
    {
        return view('admin.chatbot-responses.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'keywords' => 'required|string',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['keywords'] = array_map('trim', explode(',', $data['keywords']));
        $data['is_active'] = $request->boolean('is_active');

        ChatbotResponse::create($data);

        return redirect()->route('admin.chatbot-responses.index')
            ->with('success', 'Respuesta creada correctamente.');
    }

    public function edit(ChatbotResponse $chatbotResponse)
    {
        return view('admin.chatbot-responses.edit', compact('chatbotResponse'));
    }

    public function update(Request $request, ChatbotResponse $chatbotResponse)
    {
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'keywords' => 'required|string',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $data['keywords'] = array_map('trim', explode(',', $data['keywords']));
        $data['is_active'] = $request->boolean('is_active');

        $chatbotResponse->update($data);

        return redirect()->route('admin.chatbot-responses.index')
            ->with('success', 'Respuesta actualizada correctamente.');
    }

    public function destroy(ChatbotResponse $chatbotResponse)
    {
        $chatbotResponse->delete();
        return redirect()->route('admin.chatbot-responses.index')
            ->with('success', 'Respuesta eliminada.');
    }
}
