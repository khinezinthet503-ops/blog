<x-layout>
    <div class="container">
        <div class="row mt-2">
            <div class="col-md-2 mt-5">
                <ul class="list-group ">
                    <li class="list-group-item"> <a href="/admin/blogs">Dashboard</a></li>
                    <li class="list-group-item"> <a href="/admin/blogs/create">Create Blogs</a></li>
                </ul>
            </div>


            <div class="col-md-8">{{ $slot }}</div>
        </div>
    </div>
</x-layout>