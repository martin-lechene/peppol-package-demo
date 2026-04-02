<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Peppol Laravel — démo & intégration</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: { 500: '#0ea5e9', 600: '#0284c7', 900: '#0c4a6e' }
                    }
                }
            }
        }
    </script>
</head>
<body class="h-full bg-slate-950 text-slate-100 font-sans antialiased">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_80%_50%_at_50%_-20%,rgba(14,165,233,0.25),transparent)] pointer-events-none"></div>
    <header class="relative border-b border-slate-800/80">
        <div class="max-w-5xl mx-auto px-4 py-5 flex items-center justify-between">
            <span class="font-semibold text-lg tracking-tight">peppol-package</span>
            <nav class="flex gap-6 text-sm text-slate-400">
                <a href="{{ route('playground') }}" class="hover:text-white transition-colors">Playground</a>
                <a href="{{ url('/demo/status') }}" class="hover:text-white transition-colors">API status</a>
                <a href="https://packagist.org/packages/peppol-package/laravel-peppol-invoices" class="hover:text-white transition-colors" target="_blank" rel="noopener">Packagist</a>
                <a href="https://github.com/peppol-package/peppol-package-laravel" class="hover:text-white transition-colors" target="_blank" rel="noopener">Code du package</a>
            </nav>
        </div>
    </header>

    <main class="relative max-w-5xl mx-auto px-4 py-16 sm:py-24">
        <p class="text-brand-500 text-sm font-medium uppercase tracking-wider mb-4">Laravel · Belgique · UBL</p>
        <h1 class="text-4xl sm:text-5xl font-bold text-white tracking-tight leading-tight mb-6">
            Facturation électronique Peppol dans votre app Laravel
        </h1>
        <p class="text-lg text-slate-400 max-w-2xl mb-10 leading-relaxed">
            Package Composer pour modéliser des factures, générer un squelette XML UBL 2.1 (Peppol BIS 3.0) et optionnellement envoyer le document vers un point d’accès HTTP. Ce dépôt est la <strong class="text-slate-300">démo interactive</strong> ; la doc marketing statique vit sur <code class="text-brand-500">peppol-package-landingpage</code>.
        </p>
        <div class="flex flex-wrap gap-4 mb-20">
            <a href="{{ route('playground') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-600/25 hover:bg-brand-500 transition-colors">
                Ouvrir le playground
            </a>
            <a href="https://github.com/peppol-package/peppol-package-landingpage" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-lg border border-slate-600 px-6 py-3 text-sm font-medium text-slate-300 hover:border-slate-500 hover:text-white transition-colors">
                Site vitrine (repo)
            </a>
        </div>

        <section class="mb-16">
            <h2 class="text-xl font-semibold text-white mb-6">Installation dans un projet Laravel</h2>
            <div class="rounded-xl border border-slate-800 bg-slate-900/50 p-6 space-y-6">
                <div>
                    <p class="text-slate-500 text-sm mb-2">1. Après publication sur Packagist :</p>
                    <pre class="text-sm text-emerald-400 bg-slate-950 rounded-lg p-4 overflow-x-auto border border-slate-800">composer require peppol-package/laravel-peppol-invoices</pre>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-2">2. En développement (clone des deux repos côte à côte) :</p>
                    <pre class="text-sm text-slate-300 bg-slate-950 rounded-lg p-4 overflow-x-auto border border-slate-800 text-xs leading-relaxed">// composer.json de votre app
&quot;repositories&quot;: [{
    &quot;type&quot;: &quot;path&quot;,
    &quot;url&quot;: &quot;../peppol-package-laravel&quot;,
    &quot;options&quot;: { &quot;symlink&quot;: true }
}],
&quot;require&quot;: {
    &quot;peppol-package/laravel-peppol-invoices&quot;: &quot;@dev&quot;
}</pre>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-2">3. Migrations &amp; configuration</p>
                    <pre class="text-sm text-emerald-400 bg-slate-950 rounded-lg p-4 overflow-x-auto border border-slate-800">php artisan migrate
php artisan vendor:publish --tag=e-invoices-config</pre>
                </div>
                <div>
                    <p class="text-slate-500 text-sm mb-2">4. Variables d’environnement (optionnel)</p>
                    <pre class="text-sm text-slate-300 bg-slate-950 rounded-lg p-4 overflow-x-auto border border-slate-800">E_INVOICES_TX_MODE=stub
# ou http + URL de votre AP
E_INVOICES_AP_ENDPOINT=
E_INVOICES_AP_KEY=</pre>
                </div>
            </div>
        </section>

        <section class="mb-16">
            <h2 class="text-xl font-semibold text-white mb-4">Utilisation rapide</h2>
            <pre class="text-sm text-slate-300 bg-slate-950 rounded-xl p-6 overflow-x-auto border border-slate-800 leading-relaxed">use PeppolPackage\EInvoices\Facades\Invoice;
use PeppolPackage\EInvoices\Models\Invoice as InvoiceModel;

$invoice = InvoiceModel::create([...]);
$invoice->lineItems()->create([...]);
$invoice->calculateTotals();

$xml = Invoice::generate($invoice, format: 'PEPPOL_BIS');
$result = Invoice::transmit($invoice);</pre>
        </section>

        <p class="text-slate-500 text-sm">
            Rappel : une mise en production Peppol nécessite un <strong class="text-slate-400">point d’accès certifié</strong> et une conformité métier (EN16931). Ce package fournit des briques techniques, pas l’homologation réseau.
        </p>
    </main>
</body>
</html>
