<section class="admin-user-card">
    <section class="user-card-information">
        <ul>
            <li><img id="picture_profil" src="{{ asset('storage/' . $user->picture_profil) }}" alt="picture profile"></li>
            <li><h1 id="name">{{$user->name}}</h1></li>
            <li><p id="email">{{$user->email}}</p></li>
            <li><p id="birthday">{{$user->birthday}}</p></li>
            <li><p id="description">{{$user->description}}</p></li>
        </ul>
    </section>

    <section class="user-card-action">
        <form action="" method="post">
            <a id="ban-user" href="#">Ban</a>
        </form>
    </section>
</section>