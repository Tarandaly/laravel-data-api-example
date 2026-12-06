<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <style>
        :root { color-scheme: light; --line: #e4e4e7; --muted: #71717a; --bg: #fafafa; }
        * { box-sizing: border-box; }
        body { margin: 0; font: 14px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; color: #18181b; background: var(--bg); }
        header { padding: 20px 28px; background: #fff; border-bottom: 1px solid var(--line); }
        header h1 { margin: 0; font-size: 20px; }
        header p { margin: 4px 0 0; color: var(--muted); }
        main { padding: 20px 28px 40px; display: grid; gap: 20px; max-width: 1400px; }
        section { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 16px 18px; overflow-x: auto; }
        h2 { margin: 0 0 10px; font-size: 15px; }
        .grid { display: grid; gap: 20px; grid-template-columns: repeat(auto-fit, minmax(420px, 1fr)); }
        table { border-collapse: collapse; width: 100%; }
        th, td { text-align: start; padding: 6px 8px; border-bottom: 1px solid var(--line); white-space: nowrap; }
        th { color: var(--muted); font-weight: 600; font-size: 12px; }
        td.num { text-align: end; font-variant-numeric: tabular-nums; }
        code { background: #f4f4f5; padding: 2px 6px; border-radius: 5px; font-size: 13px; }
        .muted { color: var(--muted); }
        .pill { display: inline-block; padding: 1px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .green { background: #dcfce7; color: #166534; } .red { background: #fee2e2; color: #991b1b; }
        .gray { background: #f4f4f5; color: #3f3f46; } .blue { background: #dbeafe; color: #1e40af; }
        .stats { display: flex; gap: 28px; flex-wrap: wrap; }
        .stats b { font-size: 22px; display: block; }
        form { display: flex; gap: 8px; flex-wrap: wrap; align-items: end; }
        label { display: grid; gap: 2px; font-size: 12px; color: var(--muted); }
        input, select { font: inherit; padding: 6px 8px; border: 1px solid #d4d4d8; border-radius: 6px; min-width: 160px; }
        button { font: inherit; padding: 7px 14px; border: 0; border-radius: 6px; background: #18181b; color: #fff; cursor: pointer; }
        .notice { padding: 10px 14px; border-radius: 8px; background: #ecfdf5; color: #065f46; }
        .errors { padding: 10px 14px; border-radius: 8px; background: #fef2f2; color: #991b1b; }
        ol { margin: 6px 0 0; padding-inline-start: 20px; }
    </style>
</head>
<body>
<header>
    <h1>{{ config('app.name') }}</h1>
    <p>An example application for <a href="https://github.com/Tarandaly/laravel-data-api">tarandaly/laravel-data-api</a>. This page has no login: it only answers in the local environment.</p>
</header>
<main>
    <section>
        <h2>Connect Tarandaly</h2>
        <ol>
            <li>Create a token: <code>php artisan tarandaly:token "Front desk PC" --ability="*"</code></li>
            <li>In Tarandaly: <b>Connections</b> (under the Data Manager) → <b>Connect a database</b> → <b>Web app</b>. Paste the address <code>{{ $address }}</code> and the token, press <b>Test connection</b>, then save.</li>
            <li>Bring each table in with <b>Import a table…</b>, countries and customers first. Tarandaly never creates tables or columns here: it shows what the resources publish.</li>
            <li>Change records in Tarandaly and watch them here, or add a customer below and watch Tarandaly.</li>
        </ol>
    </section>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="errors">{{ $errors->first() }}</div>
    @endif

    <section>
        <h2>Add a customer from the web side</h2>
        <form method="post" action="{{ route('customers.store') }}">
            @csrf
            <label>Name <input name="name" value="{{ old('name') }}" required maxlength="120" dir="auto"></label>
            <label>Email <input name="email" type="email" value="{{ old('email') }}"></label>
            <label>Phone <input name="phone" value="{{ old('phone') }}" maxlength="40"></label>
            <label>Country
                <select name="country_id">
                    <option value="">—</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->id }}" @selected(old('country_id') == $country->id)>{{ $country->name }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit">Add</button>
        </form>
    </section>

    <div id="live" class="grid">
        <section>
            <h2>Shop</h2>
            <div class="stats">
                <div><b>{{ $counts['customers'] }}</b><span class="muted">customers</span></div>
                <div><b>{{ $counts['products'] }}</b><span class="muted">products</span></div>
                <div><b>{{ $counts['invoices'] }}</b><span class="muted">invoices</span></div>
                <div><b>{{ $changes->first()?->id ?? 0 }}</b><span class="muted">change feed position</span></div>
            </div>
        </section>

        <section>
            <h2>Latest changes in the feed</h2>
            <table>
                <tr><th>Position</th><th>Table</th><th>Change</th><th>Record</th><th>At (UTC)</th></tr>
                @forelse ($changes as $change)
                    <tr>
                        <td class="num">{{ $change->id }}</td>
                        <td>{{ $change->table_name }}</td>
                        <td>{{ $change->op }}</td>
                        <td>{{ $change->record_key }}</td>
                        <td class="muted">{{ \Illuminate\Support\Str::before((string) $change->created_at, '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">No change yet. Seeded records are downloaded by Tarandaly when a table is imported.</td></tr>
                @endforelse
            </table>
        </section>

        <section>
            <h2>Customers <span class="muted">(latest changed first)</span></h2>
            <table>
                <tr><th>#</th><th>Name</th><th>Email</th><th>Country</th><th>Status</th><th>Credit limit</th><th>Updated</th></tr>
                @foreach ($customers as $customer)
                    <tr>
                        <td class="num">{{ $customer->id }}</td>
                        <td dir="auto">{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td>{{ $customer->country?->name }}</td>
                        <td><span class="pill {{ $customer->status === 'active' ? 'green' : 'red' }}">{{ $customer->status }}</span></td>
                        <td class="num">{{ number_format((float) $customer->credit_limit, 2) }}</td>
                        <td class="muted">{{ $customer->updated_at?->diffForHumans() }}</td>
                    </tr>
                @endforeach
            </table>
        </section>

        <section>
            <h2>Invoices <span class="muted">(latest changed first)</span></h2>
            <table>
                <tr><th>Number</th><th>Customer</th><th>Issued</th><th>Due</th><th>Status</th><th>Total</th><th>Paid at</th></tr>
                @foreach ($invoices as $invoice)
                    <tr>
                        <td>{{ $invoice->number }}</td>
                        <td dir="auto">{{ $invoice->customer?->name }}</td>
                        <td>{{ $invoice->issued_on?->toDateString() }}</td>
                        <td>{{ $invoice->due_on?->toDateString() }}</td>
                        <td><span class="pill {{ ['draft' => 'gray', 'sent' => 'blue', 'paid' => 'green', 'void' => 'red'][$invoice->status] ?? 'gray' }}">{{ $invoice->status }}</span></td>
                        <td class="num">{{ number_format((float) $invoice->total, 2) }}</td>
                        <td class="muted">{{ $invoice->paid_at?->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </table>
        </section>

        <section>
            <h2>Products <span class="muted">(latest changed first)</span></h2>
            <table>
                <tr><th>SKU</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Active</th></tr>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->sku }}</td>
                        <td dir="auto">{{ $product->name }}</td>
                        <td>{{ $product->category }}</td>
                        <td class="num">{{ number_format((float) $product->price, 2) }}</td>
                        <td class="num">{{ $product->stock }}</td>
                        <td>{{ $product->active ? 'yes' : 'no' }}</td>
                    </tr>
                @endforeach
            </table>
        </section>
    </div>
</main>
<script>
    // Follow the changes made from Tarandaly: refresh the data every 5 seconds, unless the page is
    // hidden or someone is typing in the form.
    setInterval(async () => {
        if (document.hidden || document.activeElement?.closest('form')) return;
        try {
            const response = await fetch(location.pathname, { headers: { Accept: 'text/html' } });
            if (!response.ok) return;
            const fresh = new DOMParser().parseFromString(await response.text(), 'text/html').getElementById('live');
            if (fresh) document.getElementById('live').replaceWith(fresh);
        } catch (error) {
            // The server is restarting: try again at the next tick.
        }
    }, 5000);
</script>
</body>
</html>
