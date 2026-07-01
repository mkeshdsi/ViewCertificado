<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Perfil</title>

    <!-- LOADER -->
    <script src="{{ asset('js/loader_transaction.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('css/loader.css') }}">

    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/styles.css')}}" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.2.0/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <!-- LOADER INICIO -->
    <div class="loader">
        <div class="spinner">
            <span class="spinner-text">
                <span class="letter-m">m</span>
                <span class="letter-kesh">kesh</span>
            </span>
        </div>
    </div>
    <!-- LOADER FIM -->

    <div class="main-container d-flex">
        <div class="content">
            <nav class="navbar navbar-expand-lg" style="background: #f1cf00;">
                <div class="container-fluid">
                    <div class="d-flex justify-content-between d-md-none d-block">
                        <a class="navbar-brand fs-4" href="#">mkesh</a>
                        <button class="btn px-1 py-0 open-btn"><i class="fal fa-stream"></i></button>
                    </div>
                    <div class="collapse navbar-collapse justify-content-end">
                        <ul class="navbar-nav mb-2 mb-lg-0">
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button"
                                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                    {{ Auth::user()->name }}
                                </a>
                                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ url('user/profile') }}">
                                        {{ __('Perfil') }}
                                    </a>
                                    <a class="dropdown-item" href="{{ route('home') }}">
                                        {{ __('Home') }}
                                    </a>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <div class="dashboard-content px-5 pt-4">
                <div class="container">
                    <div class="card shadow-lg">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Editar Perfil</h5>
                        </div>
                        <div class="card-body">

                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('users.update.profile', $user->id) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name">Nome <span class="text-danger">*</span></label>
                                        <input type="text" name="name" id="name"
                                               class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                               value="{{ old('name', $user->name) }}" required>
                                        @error('name') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email">E-mail</label>
                                        <input type="email" id="email" class="form-control" value="{{ $user->email }}" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone_number">Telefone</label>
                                        <input type="text" name="phone_number" id="phone_number"
                                               class="form-control {{ $errors->has('phone_number') ? 'is-invalid' : '' }}"
                                               value="{{ old('phone_number', $user->phone_number) }}">
                                        @error('phone_number') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Função</label><br>
                                        @if ($user->roles->isNotEmpty())
                                            @foreach ($user->roles as $role)
                                                <span class="badge bg-info">{{ $role->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="badge bg-danger">Sem função</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label>Estado</label><br>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" name="status" value="1" {{ $user->status == 1 ? 'checked' : '' }} disabled>
                                            <label class="form-check-label">Activo</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input type="radio" class="form-check-input" name="status" value="0" {{ $user->status == 0 ? 'checked' : '' }} disabled>
                                            <label class="form-check-label">Inactivo</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label>Tipo de Utilizador</label><br>
                                        @if ($user->usertype)
                                            <span class="badge bg-primary">{{ $user->usertype }}</span>
                                        @else
                                            <span class="badge bg-danger">Sem tipo</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password">Nova Senha</label>
                                        <input type="password" name="password" id="password"
                                               class="form-control {{ $errors->has('password') ? 'is-invalid' : '' }}"
                                               placeholder="Digite nova senha (opcional)">
                                        @error('password') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation">Confirmar Senha</label>
                                        <input type="password" name="password_confirmation" id="password_confirmation"
                                               class="form-control" placeholder="Confirme a nova senha">
                                    </div>
                                </div>

                                <div class="mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-save"></i> Actualizar
                                    </button>
                                    <a href="{{ route('home') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Voltar
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
    <script>
        document.querySelector('form').addEventListener('submit', function (event) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            if (password && password.length < 8) {
                event.preventDefault();
                alert('A senha deve ter pelo menos 8 caracteres.');
            } else if (password && password !== confirmPassword) {
                event.preventDefault();
                alert('As senhas não coincidem.');
            }
        });
    </script>
</body>
</html>
