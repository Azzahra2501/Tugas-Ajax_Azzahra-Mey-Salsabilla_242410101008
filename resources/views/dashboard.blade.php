<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dailo Dashboard</title>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Segoe UI',sans-serif;
        }

        body{
            background:
            linear-gradient(135deg,#ffe4ef,#efe7ff,#e6f0ff);
            min-height:100vh;
            padding:60px 20px;
            color:#312e55;
        }

        .container{
            width:100%;
            max-width:1200px;
            margin:auto;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            margin-bottom:35px;
        }

        .logo{
            font-size:34px;
            font-weight:700;
            color:#7c3aed;
            margin-bottom:6px;
        }

        .subtitle{
            color:#6b7280;
            font-size:15px;
        }

        .logout{
            border:none;
            background:linear-gradient(135deg,#ff6ea9,#ff4d8d);
            color:white;
            padding:12px 24px;
            border-radius:14px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:.25s;
        }

        .logout:hover{
            transform:translateY(-2px);
        }

        .wrapper{
            display:grid;
            grid-template-columns:340px 1fr;
            gap:22px;
            align-items:start;
        }

        .card{
            background:rgba(255,255,255,.58);
            backdrop-filter:blur(14px);
            border:1px solid rgba(255,255,255,.6);
            border-radius:28px;
            padding:28px;
            box-shadow:0 10px 40px rgba(124,58,237,.08);
        }

        .card h2{
            font-size:22px;
            margin-bottom:8px;
            color:#2d2355;
        }

        .card p{
            color:#7b7692;
            font-size:15px;
            margin-bottom:28px;
            line-height:1.6;
        }

        label{
            display:block;
            margin-bottom:10px;
            font-size:14px;
            font-weight:600;
            color:#524d70;
        }

        input,
        select{
            width:100%;
            border:none;
            outline:none;
            background:#f7f4ff;
            border:1px solid #e8ddff;
            padding:15px 18px;
            border-radius:18px;
            margin-bottom:18px;
            font-size:15px;
            color:#312e55;
        }

        input:focus,
        select:focus{
            border-color:#b794ff;
            box-shadow:0 0 0 4px rgba(167,139,250,.15);
        }

        .add-btn{
            width:100%;
            border:none;
            padding:16px;
            border-radius:18px;
            background:linear-gradient(135deg,#7c3aed,#ec4899);
            color:white;
            font-size:16px;
            font-weight:600;
            cursor:pointer;
            transition:.25s;
        }

        .add-btn:hover{
            transform:translateY(-2px);
        }

        .right-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:22px;
            gap:20px;
        }

        .right-top input{
            width:260px;
            margin-bottom:0;
        }

        .task{
            background:rgba(255,255,255,.5);
            border:1px solid rgba(255,255,255,.7);
            padding:24px;
            border-radius:24px;
            margin-bottom:18px;
            transition:.25s;
        }

        .task:hover{
            transform:translateY(-2px);
        }

        .task-name{
            font-size:25px;
            font-weight:700;
            margin-bottom:20px;
            color:#51406d;
        }

        .info-box{
            background:#faf7ff;
            border-radius:18px;
            padding:14px 16px;
            margin-bottom:14px;
        }

        .info-label{
            font-size:12px;
            font-weight:700;
            color:#b4aacd;
            text-transform:uppercase;
            margin-bottom:5px;
        }

        .info-value{
            font-size:15px;
            font-weight:600;
            color:#70698d;
        }

        .action{
            display:flex;
            gap:12px;
            margin-top:18px;
        }

        .done-btn{
            border:none;
            background:#efe8ff;
            color:#9b6bff;
            padding:12px 18px;
            border-radius:14px;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
        }

        .delete-btn{
            border:none;
            background:#ffe5ec;
            color:#ff5f88;
            padding:12px 18px;
            border-radius:14px;
            font-size:15px;
            font-weight:600;
            cursor:pointer;
        }

        .task-done .task-name{
            opacity:.55;
            text-decoration:line-through;
        }

        .task-done .info-box{
            opacity:.65;
        }

        .action button{
            opacity:1 !important;
            pointer-events:auto !important;
        }

        @media(max-width:900px){

            .wrapper{
                grid-template-columns:1fr;
            }

            .right-top{
                flex-direction:column;
                align-items:flex-start;
            }

            .right-top input{
                width:100%;
            }

        }

    </style>
</head>
<body>

<div class="container">

    <div class="topbar">

        <div>

            <div class="logo">
                Dailo
            </div>

            <div class="subtitle">
                Aplikasi produktivitas modern untuk mengatur aktivitas harian dengan lebih rapi.
            </div>

        </div>

        <form id="logoutForm">

            @csrf

            <button type="submit" class="logout">
                Logout
            </button>

        </form>

    </div>

    <div class="wrapper">

        <div class="card">

            <h2>Tambah Task</h2>

            <p>
                Tambahkan task baru dan atur prioritasnya.
            </p>

            <label>Nama Task</label>

            <input type="text" id="title" placeholder="Masukkan task">

            <label>Kategori</label>

            <input type="text" id="category" placeholder="Masukkan kategori">

            <label>Deadline</label>

            <input type="date" id="deadline">

            <label>Prioritas</label>

            <select id="priority">

                <option value="Low">Rendah</option>
                <option value="Medium">Sedang</option>
                <option value="High">Tinggi</option>

            </select>

            <button type="button" class="add-btn" id="addTaskBtn">
                Tambah Task
            </button>

        </div>

        <div class="card">

            <div class="right-top">

                <div>

                    <h2>Aktivitas</h2>

                    <p>
                        Semua task yang sudah dibuat.
                    </p>

                </div>

                <input type="text" id="search" placeholder="Cari task">

            </div>

            <div id="taskList">

                @foreach($tasks as $task)

                <div class="task {{ $task->is_done ? 'task-done' : '' }}" id="task-{{ $task->id }}">

                    <div class="task-name">
                        {{ $task->title }}
                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Kategori
                        </div>

                        <div class="info-value">
                            {{ $task->category }}
                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Deadline
                        </div>

                        <div class="info-value">
                            {{ $task->deadline }}
                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Prioritas
                        </div>

                        <div class="info-value">
                            {{ $task->priority }}
                        </div>

                    </div>

                    <div class="action">

                        <button
                            class="done-btn"
                            onclick="toggleTask({{ $task->id }})">

                            {{ $task->is_done ? 'Batal Selesai' : 'Selesai' }}

                        </button>

                        <button
                            class="delete-btn"
                            onclick="deleteTask({{ $task->id }})">

                            Hapus

                        </button>

                    </div>

                </div>

                @endforeach

            </div>

        </div>

    </div>

</div>

<script>

$('#addTaskBtn').click(function(){

    $.ajax({

        url:'/tasks',
        type:'POST',

        data:{
            _token:'{{ csrf_token() }}',
            title:$('#title').val(),
            category:$('#category').val(),
            deadline:$('#deadline').val(),
            priority:$('#priority').val()
        },

        success:function(task){

            let buttonText = 'Selesai';

            let html = `

                <div class="task" id="task-${task.id}">

                    <div class="task-name">
                        ${task.title}
                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Kategori
                        </div>

                        <div class="info-value">
                            ${task.category ?? '-'}
                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Deadline
                        </div>

                        <div class="info-value">
                            ${task.deadline ?? '-'}
                        </div>

                    </div>

                    <div class="info-box">

                        <div class="info-label">
                            Prioritas
                        </div>

                        <div class="info-value">
                            ${task.priority}
                        </div>

                    </div>

                    <div class="action">

                        <button
                            class="done-btn"
                            onclick="toggleTask(${task.id})">

                            ${buttonText}

                        </button>

                        <button
                            class="delete-btn"
                            onclick="deleteTask(${task.id})">

                            Hapus

                        </button>

                    </div>

                </div>

            `;

            $('#taskList').prepend(html);

            $('#title').val('');
            $('#category').val('');
            $('#deadline').val('');
            $('#priority').val('Low');

        }

    });

});

function deleteTask(id){

    $.ajax({

        url:'/tasks/' + id,
        type:'POST',

        data:{
            _token:'{{ csrf_token() }}',
            _method:'DELETE'
        },

        success:function(){

            $('#task-' + id).remove();

        }

    });

}

function toggleTask(id){

    $.ajax({

        url:'/tasks/toggle/' + id,
        type:'POST',

        data:{
            _token:'{{ csrf_token() }}',
            _method:'PUT'
        },

        success:function(task){

            let card = $('#task-' + id);

            if(task.is_done){

                card.addClass('task-done');

                card.find('.done-btn')
                    .text('Batal Selesai');

            }else{

                card.removeClass('task-done');

                card.find('.done-btn')
                    .text('Selesai');

            }

        }

    });

}

$('#search').keyup(function(){

    $.ajax({

        url:'/tasks/search',
        type:'GET',

        data:{
            search:$(this).val()
        },

        success:function(tasks){

            $('#taskList').html('');

            tasks.forEach(task => {

                let doneClass = task.is_done ? 'task-done' : '';

                let buttonText = task.is_done
                    ? 'Batal Selesai'
                    : 'Selesai';

                $('#taskList').append(`

                    <div class="task ${doneClass}" id="task-${task.id}">

                        <div class="task-name">
                            ${task.title}
                        </div>

                        <div class="info-box">

                            <div class="info-label">
                                Kategori
                            </div>

                            <div class="info-value">
                                ${task.category ?? '-'}
                            </div>

                        </div>

                        <div class="info-box">

                            <div class="info-label">
                                Deadline
                            </div>

                            <div class="info-value">
                                ${task.deadline ?? '-'}
                            </div>

                        </div>

                        <div class="info-box">

                            <div class="info-label">
                                Prioritas
                            </div>

                            <div class="info-value">
                                ${task.priority}
                            </div>

                        </div>

                        <div class="action">

                            <button
                                class="done-btn"
                                onclick="toggleTask(${task.id})">

                                ${buttonText}

                            </button>

                            <button
                                class="delete-btn"
                                onclick="deleteTask(${task.id})">

                                Hapus

                            </button>

                        </div>

                    </div>

                `);

            });

        }

    });

});

$('#logoutForm').submit(function(e){

    e.preventDefault();

    $.ajax({

        url:'/logout',
        type:'POST',

        data:{
            _token:'{{ csrf_token() }}'
        },

        success:function(){

            window.location='/login';

        }

    });

});

</script>

</body>
</html>