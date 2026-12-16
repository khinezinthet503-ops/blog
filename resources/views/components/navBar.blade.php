 <nav class="navbar navbar-dark bg-dark">
     <div class="container">
         <a class="navbar-brand" href="/">Creative Coder</a>
         <div class="d-flex ">
             @guest


             <a href="/register" class="nav-link">Register</a>
             <a href="/login" class="nav-link">Login</a>

             @else
             @can('admin')
             <a href="/admin/blogs" class="nav-link">Dashboard</a>

             @endcan


             <img src="{{auth()->user()->avator}}" width="50" height="50" class="rounded-circle" alt="">
             <a href="/register" class="nav-link">Welcome {{auth()->user()->name}}</a>
             <form action="/logout" method="POST">
                 @csrf
                 <button type="submit" class="nav-link btn btn-link">Log out</button>
             </form>
             @endguest


             <a href="/#blogs" class="nav-link">Blogs</a>
             <a href="#subscribe" class="nav-link">Subscribe</a>
         </div>
     </div>
 </nav>