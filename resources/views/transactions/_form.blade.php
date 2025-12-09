<div class="form-group mb-3">
    <label>Category</label>
    <select name="category_id" class="form-control" required>
        <option value="">-- Select Category --</option>
        @foreach($categories as $c)
            <option value="{{ $c->id }}" 
                {{ isset($transaction) && $transaction->category_id == $c->id ? 'selected' : '' }}>
                {{ $c->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group mb-3">
    <label>Type</label>
    <select name="type" class="form-control" required>
        <option value="">-- Select Type --</option>
        <option value="income"  {{ isset($transaction) && $transaction->type=='income'?'selected':'' }}>Income</option>
        <option value="expense" {{ isset($transaction) && $transaction->type=='expense'?'selected':'' }}>Expense</option>
    </select>
</div>

<div class="form-group mb-3">
    <label>Amount</label>
    <input type="number" name="amount" class="form-control" required
           value="{{ $transaction->amount ?? '' }}">
</div>

<div class="form-group mb-3">
    <label>Date</label>
    <input type="date" name="date" class="form-control" required
           value="{{ $transaction->date ?? '' }}">
</div>
