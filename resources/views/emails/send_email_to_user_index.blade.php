@extends('layouts.master')

@section('css')
<link href="{{ URL::asset('assets/libs/chartist/chartist.min.css')}}" rel="stylesheet" type="text/css" />
<link href="{{ URL::asset('assets/libs/select2/select2.min.css') }}" rel="stylesheet" type="text/css" />
@endsection

@section('content')
<div class="row align-items-center">
    <div class="col-sm-6">
        <div class="page-title-box">
            <h4 class="font-size-18">Hantar Emel Kepada Pengguna</h4>
        </div>
    </div>
</div>
@if(count($errors) > 0)
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-body">
        <form class="form-validation" method="POST" action="{{ route('send_email_to_user.send_email') }}" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="form-group">
                <label>Pengguna</label>
                <select name="name" id="name" class="form-control" required>
                    <option value="">Sila pilih pengguna</option>
                </select>
            </div>
            <div class="form-group">
                <label>Emel Pengguna</label>
                <input type="text" readonly name="email" id="email" class="form-control" required>
            </div>
            <div class="form-group">
                <label>CC</label>
                <select name="cc[]" id="cc" class="form-control" multiple="multiple"></select>
            </div>
            <div class="form-group">
                <label>Tajuk</label>
                <input name="subject" id="subject" class="form-control" required value="{{ old('subject') }}" />
            </div>
            <div class="form-group">
                <label>Isi Kandungan</label>
                <textarea name="content" id="content" class="form-control" rows="5">{{ old('content') }}</textarea>
            </div>
            <div class="form-group">
                <label>Files</label>
                <input type="file" class="form-control" name="files[]" id="files" multiple>
                <ul id="file-list" class="list-unstyled"></ul>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary">Hantar</button>
            </div>
        </form>
    </div>
</div>
@endsection


@section('script')
<script src="{{ URL::asset('assets/libs/select2/select2.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#name').select2({
            placeholder: 'Sila pilih pengguna',
            allowClear: true,
            minimumInputLength: 0,
            ajax: {
                url: "{{ route('send_email_to_user.searchUsers') }}",
                dataType: 'json',
                delay: 300,
                data: function(params) {
                    return {
                        q: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.data.map(function(u) {
                            return {
                                id: u.id,
                                text: u.name + ' (' + u.email + ')',
                                email: u.email,
                            };
                        }),
                        pagination: {
                            more: data.next_page_url !== null
                        }
                    };
                }
            }
        });

        $('#cc').select2({
            placeholder: 'Sila pilih CC',
            allowClear: true,
            width: '100%',
            ajax: {
                url: "{{ route('send_email_to_user.searchUsers') }}",
                dataType: 'json',
                delay: 300,
                data: function(params) {
                    return {
                        q: params.term,
                        page: params.page || 1
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.data.map(function(u) {
                            return {
                                id: u.email,
                                text: u.name + ' (' + u.email + ')',
                                email: u.email
                            };
                        }),
                        pagination: {
                            more: data.next_page_url !== null
                        }
                    };
                }
            }
        });

        $('#name').on('select2:select', function(e) {
            var selectedUser = e.params.data;
            $('#email').val(selectedUser.email);
        });

        $('#name').on('select2:clear', function(e) {
            $('#email').val('');
        });

        $('#files').change(function() {
            let files = this.files;
            let list = $('#file-list');
            list.empty();

            Array.from(files).forEach(function(file, index) {
                let icon = file.type.startsWith('image') ? 'image' : file.type.startsWith('video') ? 'video' : 'file';
                $('<li>').append('<i class="mr-2 fas fa-' + icon + '"></i>')
                    .append(document.createTextNode(file.name))
                    .appendTo(list);
            });
        });
    });
</script>
@endsection