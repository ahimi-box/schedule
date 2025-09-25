@extends('layouts.app')
@section('title', 'スケジュール')

@section('content')

<div class="success">
  <div class="alert"></div>  
</div>

<div id='calendar'></div>

@include('schedules.create')
@include('schedules.edit')

<script>
  document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');
  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',

    headerToolbar: {
      left: 'prev,next,today',
      center: 'title',
      // right: 'dayGridMonth,timeGridWeek,listWeek,multiMonthFourMonth'
      right: 'dayGridMonth,timeGridWeek,dayGridDay,multiMonthFourMonth'
    },
    views: {
      // 7日間のビュー
      timeGridFourDay: {
        type: 'timeGrid',
        duration: { days: 7 }
      },
      // 任意の期間の複数月ビューを作成できます。次の例では、12か月のビューを作成します。
      multiMonthFourMonth: {
        type: 'multiMonth',
        duration: { months: 12 }
      }
    },
    //ボタンに表示するテキスト
    buttonText: {
      prev:     '<',
      next:     '>',
      today:    '今日',
      dayGridMonth: '月',
      timeGridWeek: '週',
      dayGridDay: '日',
      listWeek: '今週の予定',
      // listday: '今日の予定',
      multiMonthFourMonth: '複数月',
    },
    allDayText: '',
    timeZone: 'Asia/Tokyo',
    locale: 'ja',
    height: 'auto',
    // カレンダー上のイベントを変更
    editable: true,
    // ドロップ可
    droppable: true,
    // クリックしてドラッグ
    selectable: true,
    // selectHelper: true, // これをtrueにすると範囲設定できます
    eventTimeFormat: { // like '14:30:00'
      hour: '2-digit',
      minute: '2-digit',
      hour12: false
    },
    eventDisplay: 'block',

    events: @json($schedules),
    // events: '/',
       // events: @json($schedules),
    // googleから祝日ゲット
    // googleCalendarApiKey: 'AIzaSyDNcP7UfCtKdbnIuIjwlxSkHHAXtjD_Pcw',
    //   eventSources: [
    //     {
    //       events: @json($schedules),
    //     },
    //     {
    //       googleCalendarId: 'ja.japanese#holiday@group.v.calendar.google.com',
    //       textColor: 'red',
    //       color: '#ee82ee',
    //       className: 'holiday',,
    //     }
    //   ],

    // カレンダーに設定したイベントクリック時のイベント
    eventClick: function(info) {
      // hiddenにidを送る
      $('input#id').val(info.event.id);
      // console.log(info.event);
      // console.log('id:' + info.event.id);
      // console.log('start:' + info.event.start);
      // console.log('start event無し:' + info.start);
      // console.log(info.event.startStr);
      // console.log('end:' + info.event.end);
      // console.log('探す：', info);
      // console.log(info.event.endStr);
      // console.log('title:' + info.event.title);
      // console.log('place:' + info.event.extendedProps.place);
      // console.log('content:'+ info.event.extendedProps.content);
      // console.log('textColor:' + info.event.textColor);
      // console.log('color:' + info.event.color);
      // console.log(info.event.calendar);
      // console.log('backgroundColor:' + info.event.backgroundColor);
      // console.log($(selector).selectpicker('val'));
      starttime = moment(info.event.start).format('YYYY-MM-DD HH:mm');
      endtime = moment(info.event.end).format('YYYY-MM-DD HH:mm');
      // モーダルにセット
      $('input#start').val(starttime);
      // もしendがnullだったら、
      if(info.event.end === null) {
        // console.log('nullだね');
        $('input#end').val(starttime);
      } else {
        $('input#end').val(endtime);
      }
      $('input#title').val(info.event.title);
      $('input#place').val(info.event.extendedProps.place);
      $('textarea#content').val(info.event.extendedProps.content);

      if ( "white" === info.event.textColor) {
        $('input#Radio1').prop('checked', true);
        // console.log("white.checkedしました");
      } else {
        $('input#Radio2').prop('checked', true);
        // console.log("black.checkedしました");
      }

      $('select#color').val(info.event.backgroundColor);
      $('#editModal').modal('show');

      $('input, textarea, select').on('change',function(e){
        // title = $(this).val();
        if (e.target.id === 'start') {
          start = e.target.value;
          // console.log('start:',start);
          $('input#start').val(start);
        } else if (e.target.id === 'end') {
          end = e.target.value;
          // console.log('end:',end);
          $('input#end').val(end);
        } else if (e.target.id === 'title') {
          title = e.target.value;
          // console.log('title:',title);
          $('input#title').val(title);
        } else if (e.target.id === 'place') {
          place = e.target.value;
          // console.log('place:',place);
          $('input#place').val(place);
        } else if (e.target.id === 'content') {
          content = e.target.value;
          // console.log('content:',content);
          $('textarea#content').val(content);
        } else if (e.target.name === 'textColor') {
          if (e.target.value === "white") {
            $('input#Radio1').prop('checked', true);
            // console.log('whiteに変更しました');
          } else {
            $('input#Radio2').prop('checked', true);
            // console.log('blackに変更しました');
          }
        } else if (e.target.id === 'color') {
          color = e.target.value;
          // console.log('color:',color);
          $('select#color').val(color);
        }
        // startよりendが小さかったらエラー
        if($('input#start').val() > $('input#end').val()){
          // errorメッセージ
          errorMessage("※終了時間のエラーです。");
        } else {
          $(".error").html('');
        }
      });
      
      // console.log('startvalue:', $('input#start').val());
      // console.log('endvalue:', $('input#end').val());
      // console.log('titlevalue:', $('input#title').val());
      // console.log('placevalue:', $('input#place').val());
      // console.log('contentvalue:', $('textarea#content').val());
      // console.log('textcolorvalue:', $('input[name=textColor]:checked').val());
      // console.log('colorvalue', $('select#color').val());    
      // 更新ボタンをクリックしたら
      $('#editForm').submit(function(e) {
        // submitイベントの本来の動作を止める
        e.preventDefault();
        $('#updatebtm').html('送信中...');
        $("#updatebtm").prop('disabled', true);
        
        $.ajax({
          url: "{{ route('schedules.update') }}",
          type:'PUT',
          data: {
            // 情報をセット
            id: $('input#id').val(),
            start: $('input#start').val(),
            end: $('input#end').val(),
            title: $('input#title').val(),
            place: $('input#place').val(),
            content: $('textarea#content').val(),
            textColor: $('input[name=textColor]:checked').val(),
            color: $('select#color').val(),
          },
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: (res) => {
            // console.log(res);
            $('#updatebtm').html('更新');
            // 閉じる
            $('#editModal').modal('hide');
            // リロード
            location.reload();
            displayMessage("更新しました");
          },
          error: function(XMLHttpRequest, textStatus, errorThrown){
            console.log('error!!!');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
          }
        })
      });

      // 削除ボタンをクリックしたら
      $('#destroyForm').submit(function(e) {
        // submitイベントの本来の動作を止める
        e.preventDefault();
        var deleteMsg = confirm("本当に削除してもいいですか?");
        if (deleteMsg) {
          $('#destroybtm').html('削除中...');
          $.ajax ({
            url: "{{ route('schedules.destroy') }}",
            type:'delete',
            data: { id: info.event.id },
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(res) {
              // console.log('res:',res);
              $('#destroybtm').html('削除');
              // 閉じる
              $('#editModal').modal('hide');
              // イベント削除
              info.event.remove();
              // リロード
              location.reload();
              displayMessage("削除しました");
            },
            error: function(XMLHttpRequest, textStatus, errorThrown){
            console,log('error!!!');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
            }
          })
        } else {
          $('#destroybtm').html('削除');
        }
      });
    },
  
    select: function(info, successCallback, failureCallback) {
      $('#createForm').trigger("reset");
      // console.log(info);
      // console.log('event無し:',info.start);
      // console.log('eventあり:',info.event.start);
      // console.log('event無し:',info.end);
      // console.log('eventあり:',info.event.end);
      time = moment().format('HH:mm');
      // starttime = moment(info.start).format('YYYY-MM-DD HH:mm');
      starttime = moment(info.start).add(time,'milliseconds').format('YYYY-MM-DD HH:mm');
      // starttime = moment(new Date(info.start)).format('YYYY-MM-DD HH:mm');
      // endtime = moment(info.end).add(-1, 'days').format('YYYY-MM-DD HH:mm');
      endtime = moment(info.end).add(-1, 'days').add(time,'milliseconds').format('YYYY-MM-DD HH:mm');
      // console.log(starttime); 
      // console.log(endtime);
      // console.log('newDate()', new Date());
      // console.log('monent()', moment().format('HH:mm'));
      // console.log('test:', moment(info.start).add(time,'milliseconds').format('YYYY-MM-DD HH:mm'));
      // console.log('testend:', moment(info.end).add({days: -1,milliseconds: time}).format('YYYY-MM-DD HH:mm'));
      // console.log('testend:', moment(info.end).add(-1, 'days').add(time,'milliseconds').format('YYYY-MM-DD HH:mm'));
       
      // 値セット
      $(".error").html('');
      $('input#start').val(starttime);
      $('input#end').val(endtime);
      $('#createModal').modal('show');
      // 値が書き換えられたら
      $('input').on('change',function(e){
        // title = $(this).val();
        if (e.target.id === 'start') {
          // title = $(this).val();
          start = e.target.value;
          // console.log('start:',start);
          $('input#start').val(start);
        } else if (e.target.id === 'end') {
          end = e.target.value;
          // console.log('end:',end);
          $('input#end').val(end);
        }
        // startよりendが小さかったらエラー
        if($('input#start').val() > $('input#end').val()){
          // errorメッセージ
          errorMessage("※終了時間のエラーです。");
        } else {
          $(".error").html('');
        }
      }),
      // console.log('start', $('input#start').val());
      // console.log('end', $('input#end').val());
      // 登録ボタンをクリックしたら 
      $('#createForm').submit(function(e) {
        // submitイベントの本来の動作を止める
        e.preventDefault();
      
        $('#createbtm').html('送信中...');
        $("#createbtm").prop('disabled', true);
        $.ajax({
          url: "{{ route('schedules.store') }}",
          type:'POST',
          data: {
            // 情報をセット
            start: $('input#start').val(),
            end: $('input#end').val(),
            title: $('input#title').val(),
            place: $('input#place').val(),
            content: $('textarea#content').val(),
            textColor: $('input[name=textColor]:checked').val(),
            color: $('select#color').val(),
          },
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: (res) => {
            // console.log(res.end);
            console.log(res);
            calendar.addEvent({
              title: res.title,
              start: res.start,
              end: res.end,
              textColor: res.textColor,
              color: res.color,
              extendedProps: {
                place: res.place,
                content: res.content,
              },
            }),
            $('#createbtm').html('登録');
            // 閉じる
            $('#createModal').modal('hide');
            // リロード
            location.reload();
            displayMessage("登録しました");
          },
          error: function(XMLHttpRequest, textStatus, errorThrown){
            console.log('error!!!');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
          }
        })
      });
    },

    eventDrop: function(event,oldEvent,info) {
      // イベントをドラッグして別日に移動させた時のイベント
      oldstarttime = moment(event.oldEvent.start).format('YYYY-MM-DD HH:mm');
      starttime = moment(event.event.start).format('YYYY-MM-DD HH:mm');
      if(event.event.end === null) {
        endtime = moment(event.event.start).format('YYYY-MM-DD HH:mm');
      } else {
        endtime = moment(event.event.end).format('YYYY-MM-DD HH:mm');
      }
      var editMsg = confirm("変更しますか？\n id：" + event.event.id + "\n" + "旧開始日時："+ oldstarttime + "\n" + "↓\n" + "開始日時："+ starttime + "\n" + "件名：" + event.event.title );
      // console.log(event.oldEvent.start);
      // console.log(event);
      // console.log(event.event.id);
      // console.log(event.event.start);
      // console.log('starttime:',starttime);
      // console.log(event.event.end);
      // console.log('endtime:',endtime);
      // console.log(event.event.title);
      // console.log(event.event.extendedProps.place);
      // console.log(event.event.extendedProps.content);
      // console.log(event.event.textColor);
      // console.log(event.event.backgroundColor);
      if (editMsg) {          
        $.ajax({
          url: "{{ route('schedules.update') }}",
          type:'PUT',
          data: {
            // 情報をセット
            id: event.event.id,
            start: starttime,
            end: endtime,
            title: event.event.title,
            place: event.event.extendedProps.place,
            content: event.event.extendedProps.content,
            textColor: event.event.textColor,
            color: event.event.backgroundColor,
          },
          headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: (res) => {
            // console.log(res);
            // $('#updatebtm').html('更新');
            // 閉じる
            // $('#editModal').modal('hide');
            // リロード
            location.reload();
            displayMessage("更新しました");
          },
          error: function(XMLHttpRequest, textStatus, errorThrown){
            console.log('error!!!');
            console.log("XMLHttpRequest : " + XMLHttpRequest.status);
            console.log("textStatus     : " + textStatus);
            console.log("errorThrown    : " + errorThrown.message);
          }
        })
      } else {
        // 元の位置に戻す
        event.revert();
      }
    },
  
    // eventClick: function(info) {
    //   // イベントをクリックしたときの動作
    //   info.jsEvent.preventDefault(); // ブラウザのデフォルト動作をキャンセル
  
    // 日付から「日」を消したい「1日」「2日」「3日」→「1」「2」「3」
    dayCellContent: function(e){
      // console.log('e:',e);
      // console.log('e.dayNumberText.replace():',e.dayNumberText.replace("日", ""));
      return e.dayNumberText.replace("日", "");
    },

    // googleから祝日ゲット
    //   googleCalendarApiKey: 'AIzaSyDNcP7UfCtKdbnIuIjwlxSkHHAXtjD_Pcw',
    //   events: {
    //     googleCalendarId: 'ja.japanese#holiday@group.v.calendar.google.com',
    //     textColor: 'red',
    //     backgroundColor: '#ffffff00',
    //     borderColor: '#ffffff00'
    //   }
    
  });
  
  function displayMessage(message) {
  let success = '<div class="alert alert-success" role="alert"><b>' + message + '</b></div>'
  // $(".alert").html(message);
  $(".alert").html(success);
  setInterval(function() { 
    $(".success").fadeOut(); }, 2000);
  }

  function errorMessage(errormessage) {
  let error = '<div class="alert alert-danger" role="alert"><b>' + errormessage + '</b></div>'
  // $(".alert").html(message);
  $(".error").html(error);
  // setInterval(function() { 
  //   $(".danger").fadeOut(); },1000);
  }
    
  calendar.render();
 
  });
</script>


@endsection
