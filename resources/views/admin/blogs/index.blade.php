<x-admin-layout>
    <h3 class="text-center">Blogs</h3>

    <!-- Success Alert Box -->
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    <x-card-wrapper>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Title</th>
                    <th scope="col">intro</th>
                    <th scope="col" colspan="2">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($blogs as $blog)
                <tr>
                    <td><a href="/blogs/{{$blog->slug}}" target="_blank">{{$blog->title}}</a></td>
                    <td>{{$blog->intro}}</td>
                    <td><a href="/admin/blogs/{{$blog->id}}/edit" class="btn btn-warning">Edit</a></td>
                    <td>
                        <!-- Button that triggers the Bootstrap Modal -->
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#deleteModal{{ $blog->id }}">
                            Delete
                        </button>

                        <!-- Bootstrap Modal for Confirmation -->
                        <div class="modal fade" id="deleteModal{{ $blog->id }}" tabindex="-1"
                            aria-labelledby="deleteModalLabel{{ $blog->id }}" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="deleteModalLabel{{ $blog->id }}">Confirm Deletion
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        Are you sure you want to delete <strong>"{{ $blog->title }}"</strong>?
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary"
                                            data-bs-dismiss="modal">Cancel</button>

                                        <!-- Actual Delete Form -->
                                        <form action="/admin/blogs/{{$blog->id}}/delete" method="POST">
                                            @csrf
                                            @method("DELETE")
                                            <button type="submit" class="btn btn-danger">Yes, Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End Modal -->

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $blogs->links() }}
    </x-card-wrapper>
</x-admin-layout>