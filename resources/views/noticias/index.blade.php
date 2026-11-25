<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="font-family: 'Coda', cursive;">
            {{ __('Noticias') }}
        </h2>
    </x-slot>

    <div class="py-12 ">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 ">
            

            @if(auth()->user()->is_admin)
            <!-- Botón Agregar -->
            <button style="display: flex; justify-content: center; align-items: center; margin-bottom:-20px;" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Añadir Noticia 
            <img src="/imagenes/iconos/agregar-icono.png" alt="Agregar" class="iconos" style=" float:right; margin-left:5px;">
            </button>
            @endif
            
            <!-- Modal Agregar -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Añadir Noticia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">


                    <form method="POST" action="{{ url('/noticias')}}" enctype="multipart/form-data">
                    {{ csrf_field() }}
                    <div class="mb-3">
                        <label for="exampleInputEmail1" class="form-label">Autor</label>
                        <select required name="autor" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona un autor</option>
                        @foreach($autores as $z)
                        <option value="{{$z->id}}"> {{$z->name}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Fecha y Hora</label>
                        <input required type="datetime-local" name="fecha_hora" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Categoria</label>
                        <select required name="categoria" class="form-select" aria-label="Default select example">
                        <option selected>Selecciona una categoria</option>
                        @foreach($categorias as $y)
                        <option value=" {{$y->id_categoria}} "> {{$y->nombre}} </option>
                        @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Título</label>
                        <input required type="text" name="titulo" placeholder="Ingrese un título" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Subtítulo</label>
                        <input type="text" name="subtitulo" placeholder="Ingrese un subtítulo" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Entradilla</label>
                        <textarea required name="entradilla" class="form-control" aria-label="With textarea"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Cuerpo</label>
                        <textarea required name="cuerpo" class="form-control" aria-label="With textarea"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Portada</label>
                        <input required type="file" name="portada" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <input required type="hidden" name="tipo_post" value="1" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <input required type="hidden" name="condicion" value="noticia" class="form-control" id="exampleInputPassword1">
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Añadir</button>
                    </form>
                </div>
                </div>
            </div>
            </div>
            <!-- Final Modal Agregar -->
            <br>


            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg" style="border: 1px solid gray;">

            <!-- Carrusel Anuncios-->
            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel" style="margin-top:20px;">
            <div class="carousel-inner">
                @foreach($noticias as $key => $p)
                <div class="carousel-item {{$key==0 ? 'active':''}}" style="width: 1000px; margin-left:107px; margin-right:107px;">
                <img src="{{asset($p->portada)}}" alt="{{$p->titulo}}" class="d-block w-100">
                </div>
                @endforeach
            </div>
            
            </div>
            <br>

                <!--
                <h4 class="header-post">NOTICIAS</h4>
                @foreach($noticias as $x)
                <div class="card mb-3 border-secondary" >
                <img style="height:150px;" src="https://media.istockphoto.com/vectors/default-image-icon-vector-missing-picture-page-for-website-design-or-vector-id1357365823?k=20&m=1357365823&s=612x612&w=0&h=ZH0MQpeUoSHM3G2AWzc8KkGYRg4uP_kuu0Za8GFxdFc=" class="card-img-top" alt="...">
                <div class="card-body" >
                    <h5 class="card-title"><a href="/noticias/{{$x->id_post}}">{{$x->titulo}}</a></h5>
                    <p class="card-text"> {{$x->entradilla}} </p>
                    <p class="card-text"><small class="text-muted" style="color: blue !important;"> {{$x->fecha_hora}} </small></p>
                </div>
                </div>
                @endforeach
                -->

            <!-- Contenedor, Cuerpo de la pagina-->
            <div class="containerContenido">
            <!-- Contenedor Columna de noticias -->
                <div class="containerPost">
                    <h4 class="header-post">NOTICIAS</h4>
                    @foreach($noticias as $x)
                    <div class="card mb-3 border-secondary" >
                    <div class="row g-0">
                        <div class="col-md-4">
                        <img src=" {{asset($x->portada)}} " class="img-fluid rounded-start img-thumbnail" alt="{{$x->titulo}}">
                        </div>
                        <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><a href="/noticias/{{$x->id_post}}">{{$x->titulo}}</a></h5>
                            <p class="card-text">{{$x->entradilla}}</p>
                            <div class="containerColumnas">
                                <p class="card-text"><medium class="text-muted">Autor: {{$x->autor}} / Categoría: {{$x->categoria}}</medium></p>
                            </div>
                            <div class="card-footer">Fecha: {{$x->fecha_hora}}</div>
                        </div>
                        </div>
                    </div>
                    </div>
                    @endforeach
                </div>

                <!--
                <h6 class="header-post">Quizá te podría interesar...</h6>
                @foreach($videojuegos as $y)
                <div class="card mb-3 border-secondary" >
                <img style="height:150px;" src="https://media.istockphoto.com/vectors/default-image-icon-vector-missing-picture-page-for-website-design-or-vector-id1357365823?k=20&m=1357365823&s=612x612&w=0&h=ZH0MQpeUoSHM3G2AWzc8KkGYRg4uP_kuu0Za8GFxdFc=" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title"><a href="/videojuegos/{{$y->id_videojuego}}">{{$y->nombre}}</a></h5>
                    <p class="card-text"><small class="text-muted" style="color: blue !important;"> Género: {{$y->genero}} <br> Clasificación: {{$y->clasificacion}} <br> <medium class="text-muted" style="color: green !important; font-weight:bold;">{{$y->tipo_lista}}</medium></small></p>
                </div>
                </div>
                @endforeach
                </div>
                -->

                <!-- Contenedor Columna de Contenido Extra-->
                <div class="containerPlus">
                    <h6 class="header-post">Quizá te podría interesar...</h6>
                    @foreach($videojuegos as $y)
                    <div class="card mb-3 border-secondary">
                    <div class="row g-0">
                        <div class="col-md-8">
                        <div class="card-body">
                            <h6 class="card-title"><a href="/videojuegos/{{$y->id_videojuego}}">{{$y->nombre}}</a></h6>
                            <p class="card-text"> Género: {{$y->genero}} <br> Clasificación: {{$y->clasificacion}} <br> <small class="text-muted" style="color: green !important; font-weight:bold;">{{$y->tipo_lista}}</small></p>
                        </div>
                        </div>
                        <div class="col-md-4">
                        <img  src="{{asset($y->portada)}}" class="img-fluid rounded-start" alt="{{$y->titulo}}">
                        </div>
                    </div>
                    </div>
                    @endforeach
                </div> 
            </div>

        

                <!--
                <table class="table table-striped table-primary">
                <thead>
                    <tr>
                    <th scope="col">#</th>
                    <th scope="col">Autor</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Categoría</th>
                    <th scope="col">Título</th>
                    <th scope="col">Subtítulo</th>
                    <th scope="col">Entradilla</th>
                    <th scope="col">Cuerpo</th>
                    <th scope="col">Tipo Post</th>
                    <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($noticias as $x)
                    <tr>
                    <th scope="row"> {{$loop->iteration}} </th>
                    <td> {{$x->autor}} </td>
                    <td> {{$x->fecha_hora}} </td>
                    <td> {{$x->categoria}} </td>
                    <td> {{$x->titulo}} </td>
                    <td> {{$x->subtitulo}} </td>
                    <td> {{$x->entradilla}} </td>
                    <td> {{$x->cuerpo}} </td>
                    <td> {{$x->tipo_post}} </td>
                    <td>
                    

                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{$x->id_post}}">
                    Eliminar
                    </button>

                    <div class="modal fade" id="modalEliminar{{$x->id_post}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Eliminar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                        <form method="POST" action="{{ url('/noticias/'.$x->id_post)}}">
                        {{csrf_field()}}
                        {{method_field('DELETE')}}
                        <div class="mb-3">
                            ¿Desea eliminar la noticia: {{$x->titulo}}?
                            <input type="hidden" name="titulo" value="{{$x->titulo}}">
                        </div>

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                        </div>
                        </div>
                    </div>
                    </div>


                    </td>
                    </tr>
                    @endforeach
                </tbody>
                </table>
                -->

            </div>
        </div>
    </div>
</x-app-layout>
