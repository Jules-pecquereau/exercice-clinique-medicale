@extends('layouts.app')

@section('content')
<h1>Nouvelle consultation — {{ $patient->nom }} {{ $patient->prenom }}</h1>

<form method="post" action="{{ route('consultations.store', $patient) }}" id="consultForm">
    @csrf
    <div class="mb-3">
        <label class="form-label">Praticien</label>
        <select name="praticien_id" class="form-select" required>
            <option value="">Choisir un praticien...</option>
            @foreach($praticiens as $praticien)
                <option value="{{ $praticien->id }}">{{ $praticien->nom }} {{ $praticien->prenom }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Date</label>
        <input name="date" type="datetime-local" class="form-control" value="{{ now()->format('Y-m-d\\TH:i') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Médicaments</label>
        <input id="medSearch" class="form-control" placeholder="Rechercher un médicament...">
        <div id="results" class="list-group mt-1"></div>
        <h5 class="mt-3">Panier</h5>
        <ul id="cart" class="list-group mb-3"></ul>
        <input type="hidden" name="items" id="itemsInput">
    </div>
    <button class="btn btn-primary">Enregistrer</button>
    </form>

<script>
const search = document.getElementById('medSearch');
const results = document.getElementById('results');
const cart = document.getElementById('cart');
const itemsInput = document.getElementById('itemsInput');
let items = [];

search.addEventListener('input', async (e)=>{
    const q = e.target.value.trim();
    if (!q) { results.innerHTML=''; return; }
    try {
        const res = await fetch('/medicaments/search?q='+encodeURIComponent(q));
        const data = await res.json();
        results.innerHTML = '';
        data.forEach(m=>{
            const el = document.createElement('button');
            el.type='button'; el.className='list-group-item list-group-item-action';
            el.textContent = m.designation + (m.laboratoire ? ' — '+m.laboratoire : '');
            el.addEventListener('click', ()=>{ addToCart(m); results.innerHTML=''; search.value=''; });
            results.appendChild(el);
        });
    } catch (err) {
        console.error(err);
    }
});

window.addToCart = function(m){
    if (items.find(x=>x.code_medicament==m.code_medicament)) return;
    items.push(m);
    renderCart();
}

window.removeFromCart = function(code){
    items = items.filter(x=>x.code_medicament!=code);
    renderCart();
}

window.renderCart = function(){
    cart.innerHTML='';
    items.forEach((it, index)=>{
        const li = document.createElement('li'); li.className='list-group-item';
        li.innerHTML = `
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div><strong>${it.designation}</strong><br><small class="text-muted">${it.laboratoire||''}</small></div>
                <button type="button" class="btn btn-sm btn-danger" onclick="removeFromCart('${it.code_medicament}')">Suppr</button>
            </div>
            <div class="row g-2">
                <div class="col-12">
                    <input type="text" class="form-control form-control-sm" placeholder="Posologie (ex: 1 matin et soir)"
                           value="${it.posologie||''}" oninput="updateItem(${index}, 'posologie', this.value)">
                </div>
            </div>
        `;
        cart.appendChild(li);
    });
    itemsInput.value = JSON.stringify(items);
}

window.updateItem = function(index, field, value){
    items[index][field] = value;
    itemsInput.value = JSON.stringify(items);
}

document.getElementById('consultForm').addEventListener('submit', function(){ itemsInput.value = JSON.stringify(items); });
</script>

@endsection
