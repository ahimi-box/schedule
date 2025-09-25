<nav class="navbar bg-dark navbar-dark navbar-expand-lg">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">chiba-denki</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('schedules.index') }}">スケジュール</a>
        </li>
        {{-- <li class="nav-item">
          <a class="nav-link" href="#">メモ一覧</a>
        </li> --}}
        {{-- <li class="nav-item">
          <a class="nav-link" href="#">場所一覧</a>
        </li> --}}
        {{-- ボダン無効 --}}
        {{-- <li class="nav-item">
          <a class="nav-link disabled">Disabled</a>
        </li> --}}
      </ul>
    </div>
  </div>
</nav>













{{-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">chiba-denki</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup"
    > --}}
    {{-- <p>管理者アドレス{{($admin->email)}}</p> --}}
    {{-- 管理者 --}}
    {{-- @isset(Auth::guard('admin')->user()->email) --}}
    {{-- <ul class="navbar-nav">
      <li class="nav-item"> --}}
        {{-- <a class="nav-link" href="{{ route('admin.memorandum.index') }}">メモ一覧<span class="sr-only"></span></a> --}}
        {{-- <a class="nav-link" href="#">メモ一覧<span class="sr-only"></span></a>
      </li>
      <li class="nav-item"> --}}
        {{-- <a class="nav-link" href="{{ route('admin.place.index') }}">場所一覧</a> --}}
        {{-- <a class="nav-link" href="#">場所一覧</a>
      </li> --}}
      {{-- <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.index') }}">管理者一覧</a>
      </li> --}}
      {{-- <li class="nav-item"> --}}
        {{-- event --}}
        {{-- <a class="nav-link" href="{{ route('admin.event.index') }}">年間行事予定</a>
      </li> --}}
      {{-- <li class="nav-item"> --}}
        {{-- notice --}}
        {{-- <a class="nav-link" href="{{ route('admin.notice.index') }}">お知らせ</a>
      </li> --}}
      {{-- <li class="nav-item"> --}}
        {{-- inquiry --}}
        {{-- <a class="nav-link" href="#">問い合わせ</a>
      </li> --}}
    {{-- </ul> --}}
    {{-- <ul class="navbar-nav ms-auto">
      <li class="nav-item">
        <form action="{{ route('admin.logout') }}" method="POST">
          @csrf
          <button class="btn btn-danger">ログアウト</button>
        </form>
      </li>
    </ul> --}}
    {{-- @endisset --}}

    {{-- </div>
  </div>
</nav> --}}