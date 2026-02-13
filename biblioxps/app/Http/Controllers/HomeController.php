<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\AdmMail;
use App\Mail\LeadMail;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class HomeController extends Controller
{
    public function store(Request $request) {

        // 1. Proteção Honeypot - Se o campo "website" estiver preenchido, é bot
        if ($request->filled('website')) {
            // Silenciosamente rejeita sem dar feedback ao bot
            return redirect('/')->with('msg', 'Seus dados foram enviados, logo entraremos em contato.');
        }

        // 2. Validação de tempo mínimo (humanos levam pelo menos 3 segundos)
        $formToken = $request->input('form_token');
        if ($formToken && (time() - $formToken) < 3) {
            // Bot preencheu muito rápido
            return redirect('/')->with('msg', 'Seus dados foram enviados, logo entraremos em contato.');
        }

        // 3. Rate Limiting - máximo 3 tentativas por IP a cada hora
        $key = 'lead-form:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return redirect('/')->with('error', 'Muitas tentativas. Por favor, tente novamente em ' . ceil($seconds / 60) . ' minutos.');
        }
        RateLimiter::hit($key, 3600); // 3600 segundos = 1 hora

        // 4. Validação de dados
        $validated = $request->validate([
            'nome' => 'required|string|max:255|min:3',
            'email' => 'required|email|max:255',
            'telefone' => 'required|string|min:10|max:20',
            'instituicao' => 'required|string|max:255|min:3',
        ]);

        // 5. Filtros anti-spam adicionais
        $spamKeywords = ['http://', 'https://', 'www.', '.com', 'viagra', 'cialis', 'casino', 'bitcoin'];
        foreach ($spamKeywords as $keyword) {
            if (stripos($request->nome, $keyword) !== false || 
                stripos($request->instituicao, $keyword) !== false) {
                return redirect('/')->with('msg', 'Seus dados foram enviados, logo entraremos em contato.');
            }
        }

        // 6. Verifica se já existe um lead recente deste email (últimas 24 horas)
        $existingLead = Lead::where('email', $request->email)
            ->where('created_at', '>', now()->subDay())
            ->first();
        
        if ($existingLead) {
            return redirect('/')->with('msg', 'Você já se cadastrou recentemente. Entraremos em contato em breve.');
        }

        $lead = new Lead;
        
        $lead->nome = $request->nome;
        $lead->email = $request->email;
        $lead->telefone = $request->telefone;
        $lead->instituicao = $request->instituicao;
        $lead->data_contato = date('Y-m-d');

        if($lead->save()){

            $dados = [
                'nome' => $request->nome,
                'email' => $request->email,
                'telefone' => $request->telefone,
                'instituicao' => $request->instituicao
            ];

            Mail::to($lead->email)->send(new LeadMail());
            Mail::to('alexandre@animalleestudio.com.br')->send(new AdmMail($dados));

            return redirect('/')->with('msg', 'Seus dados foram enviados, logo entraremos em contato.');

        } else {

            return redirect('/');
            
        }
    }
}
