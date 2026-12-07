<form method="POST"
      action="{{ route('admin.referrals.adjust-points', $user) }}"
      class="bg-white rounded-xl border p-5 space-y-4">

    @csrf

    <h3 class="font-bold text-lg">Adjust User Points</h3>

    <p class="text-sm text-stone-500">
        Current balance:
        <strong>{{ number_format($user->points_balance) }} points</strong>
    </p>

    <select name="action" required class="w-full rounded-lg border-stone-300">
        <option value="credit">Credit points</option>
        <option value="debit">Debit points</option>
    </select>

    <input type="number"
           name="points"
           min="1"
           required
           placeholder="Points amount"
           class="w-full rounded-lg border-stone-300">

    <textarea name="description"
              required
              placeholder="Reason for adjustment"
              class="w-full rounded-lg border-stone-300"></textarea>

    <button class="bg-[#047857] text-white px-5 py-3 rounded-lg">
        Submit Adjustment
    </button>
</form>