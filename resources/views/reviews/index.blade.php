<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="font-family: 'Coda', cursive;">
            {{ __('Reviews') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(auth()->user()->is_admin)
            <!-- Botón Agregar -->
            <button style="display: flex; justify-content: center; align-items: center; margin-bottom:-20px;" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
            Añadir Review
            <img src="/imagenes/iconos/agregar-icono.png" alt="" class="iconos" style=" float:right; margin-left:5px;">
            </button>
            @endif

            <!-- Modal Agregar -->
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Añadir Review</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">


                    <form method="POST" action="{{ url('/reviews')}}" enctype="multipart/form-data">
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
                        <input required type="text" name="subtitulo" placeholder="Ingrese un subtítulo" class="form-control" id="exampleInputPassword1">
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
                        <label for="exampleInputPassword1" class="form-label">Conclusión</label>
                        <textarea required name="conclusion" class="form-control" aria-label="With textarea"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Calificación</label>
                        <input required type="number" name="calificacion" max="10" placeholder="Ingrese una calificación" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <label for="exampleInputPassword1" class="form-label">Portada</label>
                        <input required type="file" name="portada" class="form-control" id="exampleInputPassword1">
                    </div>
                    <div class="mb-3">
                        <input required type="hidden" name="condicion" value="review" class="form-control" id="exampleInputPassword1">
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
            

            <div id="carouselExampleSlidesOnly" class="carousel slide" data-bs-ride="carousel" style="margin-top:20px;">
            <div class="carousel-inner">
                @foreach($reviews as $key => $p)
                <div class="carousel-item {{$key==0 ? 'active':''}}" style="width: 1000px; margin-left:107px; margin-right:107px;">
                <img src="{{asset($p->portada)}}" class="d-block w-100" alt="{{$p->titulo}}">
                </div>
                @endforeach
            </div>
            </div>
            <br>

            <!-- Contenedor, Cuerpo de la pagina-->
            <div class="containerContenido">
            <!-- Contenedor Columna de Reviews-->
                <div class="containerPost">
                    <h4 class="header-post">REVIEWS</h4>
                    @foreach($reviews as $x)
                    <div class="card mb-3 border-secondary" >
                    <div class="row g-0">
                        <div class="col-md-4">
                        <img src="{{asset($x->portada)}}" class="img-fluid rounded-start img-thumbnail" alt="{{$x->titulo}}">
                        </div>
                        <div class="col-md-8">
                        <div class="card-body">
                            <h5 class="card-title"><a href="/reviews/{{$x->id_review}}">{{$x->titulo}}</a></h5>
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

            <!-- Contenedor Columna de Contenido Extra-->
                <div class="containerPlus">
                    <h6 class="header-post">Quizá te podría interesar...</h6>
                    @foreach($guias as $y)
                    <div class="card mb-3 border-secondary">
                    <div class="row g-0">
                        <div class="col-md-8">
                        <div class="card-body">
                            <h6 class="card-title"><a href="/guias/{{$y->id_post}}">{{$y->titulo}}</a></h6>
                            <p class="card-text"> Categoría: {{$y->categoria}} <br> <small class="text-muted" style="color: green !important; font-weight:bold;">{{$y->fecha_hora}}</small></p>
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
                    <th scope="col">Conclusión</th>
                    <th scope="col">Calificación</th>
                    <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reviews as $x)
                    <tr>
                    <th scope="row"> {{$loop->iteration}} </th>
                    <td> {{$x->autor}} </td>
                    <td> {{$x->fecha_hora}} </td>
                    <td> {{$x->categoria}} </td>
                    <td> {{$x->titulo}} </td>
                    <td> {{$x->subtitulo}} </td>
                    <td> {{$x->entradilla}} </td>
                    <td> {{$x->cuerpo}} </td>
                    <td> {{$x->conclusion}} </td>
                    <td> {{$x->calificacion}} </td>
                    <td>


                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalEliminar{{$x->id_review}}">
                    Eliminar
                    </button>

                    <div class="modal fade" id="modalEliminar{{$x->id_review}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Eliminar Registro</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">  

                        <form method="POST" action="{{ url('/reviews/'.$x->id_review)}}">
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
