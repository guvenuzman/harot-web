<?php

namespace App\Http\Controllers;

use App\Mail\SubmissionAutoReply;
use App\Mail\SubmissionReceived;
use App\Models\Submission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class FormController extends Controller
{
    public const QUANTITIES = ['1000-5000', '5000-20000', '20000+', 'unknown'];

    public function quote(Request $request)
    {
        // Gizli alan doluysa bottur: başarılı gibi davran, kaydetme.
        if (filled($request->input('website'))) {
            return back()->with('form_sent', true);
        }

        $v = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'product_type' => ['required', 'string', 'max:80'],
            'quantity' => ['required', 'in:'.implode(',', self::QUANTITIES)],
            'has_formula' => ['nullable', 'in:ready,custom,unsure'],
            'message' => ['nullable', 'string', 'max:3000'],
            'kvkk' => ['accepted'],
        ], [], [
            'name' => __('Ad soyad'), 'company' => __('Firma'), 'email' => __('E-posta'),
            'phone' => __('Telefon'), 'product_type' => __('Ürün tipi'), 'quantity' => __('Tahmini adet'),
            'kvkk' => __('KVKK onayı'),
        ]);

        $submission = Submission::create([
            'type' => 'quote',
            'name' => $v['name'],
            'company' => $v['company'],
            'email' => $v['email'],
            'phone' => $v['phone'],
            'country' => $v['country'] ?? null,
            'message' => $v['message'] ?? null,
            'data' => [
                'product_type' => $v['product_type'],
                'quantity' => $v['quantity'],
                'has_formula' => $v['has_formula'] ?? null,
            ],
            'locale' => app()->getLocale(),
            'ip' => $request->ip(),
        ]);

        $this->notify($submission);

        return redirect()->to(url()->previous().'#form')->with('form_sent', true);
    }

    /** Başvuru kayıtlı kalır; e-posta gönderilemezse ziyaretçiye hata gösterilmez, günlüğe yazılır. */
    protected function notify(Submission $submission): void
    {
        $to = setting('forms.recipient', config('site.form_recipient'));
        try {
            $mail = Mail::to($to);
            if ($cc = setting('forms.cc')) {
                $mail->cc($cc);
            }
            $mail->send(new SubmissionReceived($submission));
            Mail::to($submission->email)->send(new SubmissionAutoReply($submission));
        } catch (\Throwable $e) {
            Log::error('Form e-postası gönderilemedi', ['submission' => $submission->id, 'error' => $e->getMessage()]);
        }
    }
}
