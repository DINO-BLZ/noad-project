<x-mail::message>
# Merci pour votre commande !

Bonjour {{ $order->full_name }},

Votre commande **{{ $order->formatted_reference }}** a bien été enregistrée.

<x-mail::table>
| Produit | Taille | Qté | Prix |
|:--------|:------:|:---:|-----:|
@foreach($order->items as $item)
| {{ $item->product_name }} | {{ $item->variant_size }} | {{ $item->quantity }} | {{ number_format($item->price * $item->quantity, 0) }} DA |
@endforeach
</x-mail::table>

**Sous-total articles : {{ number_format($order->subtotal, 0) }} DA**
**Livraison ({{ $order->delivery_type_label }}) : {{ number_format($order->shipping_cost, 0) }} DA**
**Total à payer à la livraison : {{ number_format($order->cod_amount, 0) }} DA**

Livraison à : {{ $order->address }}, {{ $order->wilaya }}
Paiement : {{ $order->payment_method === 'cod' ? 'À la livraison (COD)' : 'Carte CIB / Edahabia' }}

<x-mail::button :url="route('checkout.success', $order->id)">
Voir ma commande
</x-mail::button>

Merci de votre confiance,<br>
{{ config('app.name') }}
</x-mail::message>