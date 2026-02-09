  <table class="table table-bordered ">
    <thead>
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
            <th>Updated At</th>
        </tr>
    </thead>
        @forelse($users as $user)
    <tr>
        <td>{{ $user->id }}</td>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->created_at->format('d M Y') }}</td>
        <td>{{ $user->updated_at->format('d M Y') }}</td> 
    </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center">No Users Found!!</td>
    </tr>
    @endforelse
</table>
    <!-- Pagination -->
{!! $users->withQueryString()->links('pagination::bootstrap-5') !!}