<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function show(Request $request)
    {
        $tenant = app(\App\Tenancy\CurrentTenant::class)->tenant;
        return inertia('Billing/Show', [
            'plan' => $tenant->plan,
            'status' => $tenant->subscription_status,
            // retornar client_secret se for coletar cartão no front
        ]);
    }

    public function subscribe(Request $request)
    {
        $tenant = app(\App\Tenancy\CurrentTenant::class)->tenant;

        $data = $request->validate([
            'price_id' => ['required','string'], // plano/preço escolhido
            'payment_method_token' => ['required','string'],
        ]);

        // 1) Criar/obter customer no provedor
        // 2) Anexar método de pagamento
        // 3) Criar assinatura
        // 4) Atualizar tenant->plan e tenant->subscription_status = 'active'

        // Ex.: $tenant->update(['plan' => 'team', 'subscription_status' => 'active']);

        return back()->with('success', 'Assinatura ativada.');
    }
}
