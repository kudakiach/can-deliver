

<div class="container-fluid py-4">

    <h3 class="fw-bold mb-4">User Management</h3>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)

                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                {{ $user->getRoleNames()->implode(', ') }}
                            </td>
                            <td>{{ $user->created_at->format('d M Y') }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>

</div>

