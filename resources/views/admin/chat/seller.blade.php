@extends('admin.layout.app')
@section('content')
<style>
    .chatlist {
        padding: 1px 15px !important;

        margin-left: -37px;
        margin-right: -37px
    }

    .chat-box {
        cursor: pointer;
    }

    /* .chat-user{
        padding: 0px 0px 15px;
    } */

    .chat-user-name {
        padding: 0px 0px !important;
    }

    .chat-font {
        font-size: 18px;
    }

    /* .chat-box{
        background-color: #2f4050;
    } */
    .chat-bg {
        background-color: rgb(28, 153, 28);
    }

</style>
<div class="row">
    <div class="col-lg-12">
        <div class="ibox float-e-margins">
            <div class="ibox-title">
                <h3> Seller Chats </h3>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="tabs-container">
                        <ul class="nav nav-tabs">
                            <li><a class="nav-link active" data-toggle="tab" href="#active" onclick="getChatType(1)">
                                    Active</a></li>
                            <li><a class="nav-link" data-toggle="tab" href="#resolved" onclick="getChatType(2)">
                                    Resolved</a></li>
                        </ul>
                        <div class="tab-content">
                            <div id="active" class="tab-pane">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="tabs-container">
                                                <div class=" row">
                                                    <div class="col-md-5" style="background-color: darkgrey">
                                                        <div class="ibox ">
                                                            <div class="ibox-title">
                                                                <h5 style="color:black">Chat list</h5>
                                                                <div class="ibox-tools">
                                                                    <a class="collapse-link">
                                                                        <i class="fa fa-chevron-up"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="ibox-content">
                                                                <div class="col-md-12">
                                                                    <div class="chat-users chatlist">
                                                                        <div class="users-list chat-font" id="chatList">

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="ibox ">
                                                            <div class="ibox-title">
                                                                <h5 style="color:black">Chat details</h5>
                                                                <div class="ibox-tools">
                                                                    <a class="collapse-link">
                                                                        <i class="fa fa-chevron-up"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="ibox-content" id="sendMessageBlock">
                                                                <div class="chat-discussion" id="chatDetails">

                                                                </div>
                                                                <div class=" row">
                                                                    <div class=" col-10">
                                                                        <input type="text"
                                                                            placeholder="write something ..."
                                                                            class=" form-control" name="message"
                                                                            id="message" autofocus>
                                                                    </div>
                                                                    <div class=" col-2">
                                                                        <button class=" btn btn-primary"
                                                                            onclick="sendMessage()">Send</button>

                                                                    </div>

                                                                </div>

                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="resolved" class="tab-pane">
                                <div class="panel-body">
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="tabs-container">
                                                <div class=" row">
                                                    <div class="col-md-5" style="background-color: darkgrey">
                                                        <div class="ibox ">
                                                            <div class="ibox-title">
                                                                <h5 style="color:black">Chat list</h5>
                                                                <div class="ibox-tools">
                                                                    <a class="collapse-link">
                                                                        <i class="fa fa-chevron-up"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="ibox-content">
                                                                <div class="col-md-12">
                                                                    <div class="chat-users chatlist">
                                                                        <div class="users-list chat-font"
                                                                            id="chatList1">

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="ibox ">
                                                            <div class="ibox-title">
                                                                <h5 style="color:black">Chat details</h5>
                                                                <div class="ibox-tools">
                                                                    <a class="collapse-link">
                                                                        <i class="fa fa-chevron-up"></i>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            <div class="ibox-content">
                                                                <div class="chat-discussion" id="chatDetails1">

                                                                </div>
                                                                {{-- <div class=" row">
                                                                    <div class=" col-10">
                                                                        <input type="text" placeholder="write something ..." class=" form-control" name="message" id="message" autofocus>
                                                                    </div>
                                                                    <div class=" col-2">
                                                                        <button class=" btn btn-primary" onclick="sendMessage()">Send</button>
                                    
                                                                    </div>
                                    
                                                                </div> --}}

                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    var chatData = [];
    var chatType = 1;
    $(document).ready(function () {
        get_data();
        getMessageDetails();
        localStorage.removeItem('request_id');
        showMessage();


    });

    function get_data() {

        if (chatType == 1) {
            $('#active').addClass('active');
            $('#resolved').removeClass('active');
        } else {
            $('#resolved').addClass('active');
            $('#active').removeClass('active');

        }



        let row = `
        <div class="chat-user">
            <p style="color:black">No chat available</p>                                           
           
        </div>
        `;

        chatType == 1 ? $('#chatList').html(row) : $('#chatList1').html(row);


        $.ajax({
            url: "{{ route('seller.chat.list') }}",
            type: 'get',
            data: {
                _token: "{{ csrf_token() }}",
                chat_type: chatType

            },
            success: function (res) {
                console.log('d');
                if (res.data.length) {
                    chatType == 1 ? $('#chatList').html('') : $('#chatList1').html('');

                    let row = ``;
                    $.each(res.data, function (key, value) {
                        console.log(value);
                        row += ` <div class="chat-user chat-box"  onclick="getMessage(${value.request_id})">
                                        <div class="row bg-primary">                                        
                                            <div class="col-md-12">
                                                <div class="row">
                                                    <div class="col-md-5">
                                                        <p>Request Id : ${'#'+value.request_id}</p>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <small> ${value.created}</small>
                                                    </div>
                                                </div>                                            
                                                <div class="row">
                                                    <div class="col-md-3 ">
                                                        <img src="${value.image}" class="circle-border" width="50" height="50">
                                                    </div>
                                                    <div class="col-md-7 mt-2">
                                                        <p>${value.name} 
                                                    </div>                                          
                                                
                                                </div>
                                                <div class="row">                                                
                                                    <div class="col-md-10 ml-5">
                                                        <div class="chat-user-name ml-lg-5">
                                                            <small><i> ${(value.message).substring(0,30)}</i></small>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>`;
                    });

                    chatType == 1 ? $('#chatList').html(row) : $('#chatList1').html(row);

                }
            },
            error: function (err) {

            }
        });
    }

    function getMessage(request_id) {

        localStorage.setItem('request_id', request_id);
        chatData=[];
        getMessageDetails();
        showMessage();
    }

    function getMessageDetails() {


        var request_id = localStorage.getItem('request_id');
        $.ajax({
            url: "{{ route('seller.chat.details') }}",
            type: 'post',
            data: {
                _token: "{{ csrf_token() }}",
                request_id: request_id

            },
            success: function (res) {
                if (chatData.length < res.data.length) {
                    chatData = res.data;
                    showMessage();
                }
            },
            error: function (err) {

            }
        });
    }

    function sendMessage() {

        var request_id = localStorage.getItem('request_id');
        var message = $('#message').val();
        if (message) {

            $.ajax({
                url: "{{ route('seller.message.send') }}",
                type: 'post',
                data: {
                    _token: "{{ csrf_token() }}",
                    request_id: request_id,
                    message: message

                },
                success: function (res) {
                    if (res) {
                        getMessageDetails();
                        $('#message').val("");


                    }
                },
                error: function (err) {

                }
            });
        } else {
            $('#message').css('border', '1px solid red');
        }
    }

    function getChatType(chat_type) {
        chatType = chat_type;
        localStorage.removeItem('request_id');
        get_data();
    }
    setInterval(function () {
        getMessageDetails();
    }, 3000);

    function showMessage() {
        $('#message').css('border', '1px solid green');
        chatType == 1 ? $('#chatDetails').html('') : $('#chatDetails1').html('');
        
       
        
        if(chatData){
            let row = ``;
            $.each(chatData, function (key, value) {

                row += `<div class="chat-message ${value.isSender==0?'left':'right'} ">
                                        <img class="message-avatar" src="{{asset('admin/userprofile.png')}}" alt="">
                                        <div class="message">                                        
                                            <span class="message-date"> ${value.message_date} - ${value.time} </span>
                                            <span class="message-content ">
                                            ${value.message}
                                            </span>
                                        </div>
                                    </div>`;
            });
            if (chatType == 1) {
                $('#chatDetails').append(row);
            } else {
                $('#chatDetails1').append(row);
            }
        }
        else{
        let row = `
        <div class="chat-user">
            <p>No chat available</p>                                           
           
        </div>
        `;
        chatType == 1 ? $('#chatDetails').html(row) : $('#chatDetails1').html(row);
        }
    }

</script>
@endsection
