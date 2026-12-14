<?php

namespace App\Http\Controllers;

use App\Services\AdminAssistantService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAssistantController extends Controller
{
    public function index(): View
    {
        return $this->page();
    }

    public function ask(Request $request, AdminAssistantService $assistant): View
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'min:3', 'max:1200'],
        ]);
        $result = $assistant->respond($data['question'], (int) $request->user()->getAuthIdentifier());

        return $this->page(
            question: $data['question'],
            answer: $result['answer'],
            sources: $result['sources'],
            mode: $result['mode'],
            externalProcessing: $result['external_processing'],
        );
    }

    /**
     * @param  list<array{id: int, name: string, company: ?string, status: string, created_at: ?string}>  $sources
     */
    private function page(?string $question = null, ?string $answer = null, array $sources = [], string $mode = 'recherche_interne', bool $externalProcessing = false): View
    {
        return view('admin.assistant', [
            'title' => 'Assistant Émet',
            'question' => $question,
            'answer' => $answer,
            'sources' => $sources,
            'mode' => $mode,
            'externalProcessing' => $externalProcessing,
            'openAiReady' => (bool) config('emet.admin_assistant.openai_enabled')
                && (bool) config('emet.admin_assistant.data_sharing_approved')
                && filled(config('emet.assistant.openai_api_key'))
                && filled(config('emet.admin_assistant.model')),
        ]);
    }
}
