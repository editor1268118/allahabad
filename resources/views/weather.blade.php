<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <style>
    @import url(https://fonts.googleapis.com/css?family=Quicksand);
* {
  box-sizing: border-box;
}

html,
body {
  margin: 0px;
  width: 100%;
  min-height: 100%;
  background: hsla(233, 20%, 5%, 1);
  font-family: "Helvetica";
  display: flex;
  flex-direction: column;
  justify-content: center;
  user-select: none;
}
article {
  min-height: 100%;
  width: 430px;
  align-self: center;
  border-bottom: 8px solid hsla(233, 15%, 9%, 1);
  font-family: "Quicksand", sans-serif;
  filter: drop-shadow(5px 2px 5px hsla(233, 20%, 2%, 0.3));
}

#wrap {
  position: relative;
  height: 100%;
  width: 100%;
  background: #b48f17;
  text-shadow: 0 1px 5px hsla(233, 15%, 12%, 1),
    0 -2px 0 hsla(233, 20%, 8%, 0.2), 0 -3px 0 hsla(233, 20%, 8%, 0.5),
    0 2px 0 hsla(233, 20%, 8%, 0.4), 0 2px 1px hsla(233, 20%, 8%, 0.6);
}
#wrap[sorting="true"] .list[dragging="false"] {
  transition: all 0.2s ease-in-out;
}
.list {
  position: relative;
  height: 4rem;
  width: 100%;
  padding: 1rem 0 0 1.5rem;
  border-left: 1.5rem solid hsla(233, 15%, 9%, 1);
  border-bottom: 1px solid hsla(233, 15%, 9%, 1);
  background: hsla(233, 15%, 12%, 1);
  transition: all 200ms ease;
  &:hover {
    border-left: 1.5rem solid hsla(46, 77%, 40%, 1);
  }
}
.list > div:first-child {
  height: 18px;
  width: 100%;
  display: table-cell;
  vertical-align: middle;
  font-weight: bold;
  font-size: 17px;
  color: #bdbdbe;
}
.list#reg > div:first-child {
  &:before {
    content: "›";
    padding-right: 1.285rem;
    color: #bdbdbe;
    font-size: 1.25rem;
    transform: rotate(90deg);
  }
}
.list#imp > div:first-child {
  &:before {
    content: "✯";
    padding-right: 1rem;
    color: hsla(46, 77%, 40%, 1);
    font-size: 1rem;
  }
}
.list > span {
  font-size: 11px;
  color: #a0a2a7;
  margin-left: 4px;
}
span.rem {
  color: hsla(46, 77%, 40%, 1);
  font-weight: bold;
}
header {
  height: 10.5rem;
}
#stuff {
  display: flex;
  flex-direction: row;
  justify-content: center;
  text-align: center;
  width: 100%;
  margin: 0;
  color: hsla(233, 15%, 45%, 1);
  font-size: 1.2rem;
  padding: 1rem;
  font-weight: bold;
  letter-spacing: 1px;
  background: hsla(233, 15%, 7%, 1);
  & span {
    align-self: center;
    width: calc(100% / 3);
    &#time {
      font-size: 1.5rem;
    }
    &#sym,
    &#tem {
      font-size: 1.1rem;
      letter-spacing: 2px;
      #env {
        font-size: 1.3rem;
      }
    }
    &#wea {
      font-size: 1.3rem;
    }
    &#dn {
      font-size: 1rem;
      padding-top: 0;
    }
  }
}

ul {
  display: flex;
  flex-direction: row;
  justify-content: center;
  margin: 0;
  padding: 0;
  & li {
    width: calc(100% / 3);
    height: 7rem;
    align-self: center;
    display: inline-block;
    color: hsla(233, 15%, 35%, 1);
    padding: 1rem;
    font-weight: bold;
    background: hsla(233, 15%, 9%, 1);
    text-shadow: 0 1px 5px hsla(233, 15%, 9%, 1),
      0 -1px 0 hsla(233, 15%, 9%, 0.2), 0 -2px 0 hsla(233, 15%, 9%, 0.4),
      0 1px 0 hsla(233, 15%, 9%, 0.8), 0 1px 1px hsla(233, 15%, 9%, 1);
  }
  & span {
    display: block;
    text-align: center;
  }
}

li#cur {
  background: hsla(46, 77%, 40%, 1);
  color: hsla(233, 15%, 5%, 1);
  text-shadow: 0 1px 5px hsla(46, 77%, 40%, 1), 0 -1px 0 hsla(233, 15%, 9%, 1),
    0 -2px 0 hsla(46, 77%, 30%, 0.4), 0 1px 0 hsla(233, 15%, 9%, 1),
    0 1px 1px hsla(46, 77%, 40%, 1);
  box-shadow: inset 3px 3px 4px hsla(233, 20%, 5%, 0.25);
}
span.date {
  font-size: 2rem;
  font-weight: bold;
}
.list[dragging="true"] {
  position: absolute;
  top: 0;
  transition: all 0s linear;
  opacity: 0.8;
  box-shadow: 0px 0px 4px hsla(233, 20%, 5%, 1);
}
.list[dragging="true"][fin="true"] {
  opacity: 1;
  transition: all 0.3s ease-in-out;
  box-shadow: 0px 1px 0px hsla(233, 20%, 5%, 1),
    0px -1px 0px hsla(233, 20%, 5%, 1);
}
.list[drag_after="true"] {
  transform: translate3d(0, 52px, 0);
}
.pholder {
  display: none;
}
#wrap[sorting="true"] .pholder {
  display: block;
}
.draggable {
  position: absolute;
  height: 12px;
  width: 12px;
  border-radius: 50%;
  background: hsla(46, 77%, 40%, 1);
  top: 1.5rem;
  right: 1.8rem;
  cursor: move;
  box-shadow: inset 1px 1px 2px 1px hsla(233, 15%, 8%, 0.5);
  transition: all 0.3s ease-in-out;
  &:after,
  &:before {
    position: absolute;
    content: "";
    width: 20px;
    height: 4px;
    left: -3.5px;
    background-color: inherit;
    display: block;
    box-shadow: inset 1px 1px 2px 1px hsla(233, 15%, 8%, 0.5);
  }
}
.draggable:after {
  top: 16px;
}
.draggable:before {
  bottom: 16px;
}

  </style>
</head>
<body>
  <!--
Pure JS Draggable List Organizer
  -Mini 3-Day Auto-Update Calendar
  -Clock
  -Random,fake weather stats
!-->
<article>
  <header>
    <ul>
      <li>
        <span class = 'day' id = 'd1'></span>
        <span class = 'date' id = 'dt1'></span>
        <span class = 'mon' id = 'm1'></span>
      </li>
      <li>
        <span class = 'day' id = 'd2'></span>
        <span class = 'date' id = 'dt2'></span>
        <span class = 'mon' id = 'm2'></span>
      </li>
      <li id = 'cur'>
        <span class = 'day' id = 'd3'></span>
        <span class='date' id = 'dt3'></span>
        <span class = 'mon' id = 'm3'></span>
      </li>
    </ul>
    <div id = 'stuff'>
      <span>
        <span id ='dn'></span>
        <span id='wea'></span>&nbsp;
        <span id='tem'></span>℉
      </span>
      <span>
        <span id = 'time'></span>
        <span id = 'ampm'></span>
      </span>
      <span id='sym'>&nbsp;&nbsp;🔔&nbsp;&nbsp;📝&nbsp;&nbsp;<span id = 'env'>📩</span></span>
    </div>
  </header>
    <div id="wrap">
        <div class="list" id = 'reg'>
            <div>Mail Package</div>
            <span>Before 4pm</span>
            <div class="draggable"></div>
        </div>
        <div class="list" id = 'reg'>
            <div>Meeting w/You Know Who</div>
            <span>Confirmed 1pm</span>
            <div class="draggable"></div>
        </div>
        <div class="list" id = 'imp'>
            <div>Call Mom - Birthday!</div>
            <span class='rem'>Important Reminder!</span>
            <div class="draggable"></div>
        </div>
        <div class="list" id='reg'>
            <div>Buy Milk, Bread & Cereal</div>
            <span>Anytime Today</span>
            <div class="draggable"></div>
        </div>
        <div class="list" id = 'reg'>
            <div>Make Bank Deposit</div>
            <span>Before 4pm</span>
            <div class="draggable"></div>
        </div>
        <div class="list" id = 'imp'>
            <div>Wash Football Uniform</div>
            <span class = 'rem'>Important Reminder!</span>
            <div class="draggable"></div>
        </div>
        <div class="list" id = 'reg'>
            <div>Send Report To John</div>
            <span>Before 12pm</span>
            <div class="draggable"></div>
        </div>
        <div class="list" id = 'imp'>
            <div>Submit Vacation Time</div>
            <span class = 'rem'>Important Reminder!</span>
            <div class="draggable"></div>
        </div>
    </div>
</article>
<script>
  var $ = function(id) {
  return document.getElementById(id);
};

document.addEventListener("DOMContentLoaded", load, false);

function load() {
  var sort = new Sort("wrap");
  sort.init();
}
//clock stuff
function numPad0(str) {
  var cStr = str.toString();
  if (cStr.length < 2) str = 0 + cStr;
  return str;
}
var t = setInterval('time()', 50);

function time() {
  var currDate = new Date();
  var currSec = currDate.getSeconds();
  var currMin = currDate.getMinutes();
  var curr24Hr = currDate.getHours();
  var ampm = curr24Hr >= 12 ? 'pm' : 'am';
  currHr = curr24Hr % 12;
  currHr = currHr ? currHr : 12;
  var sttime = currHr + ':' + numPad0(currMin);
  var ssec = numPad0(currSec);
  $('time').innerHTML = sttime;
  $('ampm').innerHTML = ampm;
  if(curr24Hr>=5 && curr24Hr<=17)$('dn').innerHTML = "🌞";
  else $('dn').innerHTML = "🌜";
}
//mini 3-Day calendar
var weekday = new Array(7);
weekday[0] = "Sunday";
weekday[1] = "Monday";
weekday[2] = "Tuesday";
weekday[3] = "Wednesday";
weekday[4] = "Thursday";
weekday[5] = "Friday";
weekday[6] = "Saturday";

var month = new Array();
month[0] = "January";
month[1] = "February";
month[2] = "March";
month[3] = "April";
month[4] = "May";
month[5] = "June";
month[6] = "July";
month[7] = "August";
month[8] = "September";
month[9] = "October";
month[10] = "November";
month[11] = "December";

//get current day
var d = new Date();
var n = weekday[d.getDay()];
var n1 = d.getDate();
var n2 = month[d.getMonth()];

//get one day prior (previous day)
var p = new Date().setDate(d.getDate() - 1);
var _p = new Date(p);
var pdt = _p.getDate();
var pd = weekday[_p.getDay()];
pm = month[_p.getMonth()];

//get two days prior (first day)
var f = new Date().setDate(d.getDate() - 2);
var _f = new Date(f)
var fdt = _f.getDate();
var fd = weekday[_f.getDay()];
var fm = month[_f.getMonth()];

$('d1').innerHTML = fd;
$('dt1').innerHTML = fdt;
$('m1').innerHTML = fm;

$('d2').innerHTML = pd;
$('dt2').innerHTML = pdt;
$('m2').innerHTML = pm;

$('d3').innerHTML = n;
$('dt3').innerHTML = n1;
$('m3').innerHTML = n2;

//random temp && weather icons
var tarr = [32, 20, 55, 42, 38, 41, 60, 65, 17, 10];
var rtemp = tarr[Math.floor(Math.random() * tarr.length)];
$('tem').innerHTML = rtemp;
var warr = ["🌨","⛈","🌩","❄️","☔️","☃️","🌈","☁"];
var rw = warr[Math.floor(Math.random() * warr.length)];
$('wea').innerHTML = rw;

//draggable list Sorting
var Sort = function(target_id) {
  var _mobile = mobileCheck();
  var wrap;
  var list;
  var draggable;
  var dragging;
  var drIdx;
  var tarIdx;
  var moveable = false;
  var listname = "list";
  var dr_listname = "draggable";
  var _scroll = document.body;

  var handle = {
    up: (_mobile) ? "touchend" : "mouseup",
    move: (_mobile) ? "touchmove" : "mousemove",
    down: (_mobile) ? "touchstart" : "mousedown"
  };

  this.setScroll = function(obj) {
    _scroll = obj;
  }

  this.setListname = function(str) {
    listname = str;
  }

  this.setdrListname = function(str) {
    dr_listname = str;
  }

  function set_e() {
    wrap = $(target_id);
    list = wrap.getElementsByClassName(listname);
    draggable = wrap.getElementsByClassName(dr_listname);
    _mobile = mobileCheck();
    drIdx = null;

    wrap.setAttribute("sorting", "false");

    for (var i in draggable) {
      (function(i) {
        if (!isNaN(i)) {
          list[i].setAttribute("dragging", "false");
          list[i].setAttribute("drag_after", "false");
          draggable[i].addEventListener(handle.down, function(e) {
            if (!moveable) return;
            window.addEventListener(handle.move, move);
            window.addEventListener(handle.up, up);
            var wrap_height = list.length * list[0].offsetHeight;
            wrap.style.height = wrap_height + "px";
            e.preventDefault();
            if (_mobile && e.touches.length != 1) return;
            drIdx = Number(i);
            dragging = wrap.appendChild(list[drIdx].cloneNode(true));
            dragging.setAttribute("dragging", "true");
            list[i].style.display = "none";
            tarIdx = i;
            var y;
            if (_mobile) y = e.touches[0].pageY - (dragging.offsetHeight / 2);
            else y = e.pageY - (dragging.offsetHeight / 2);
            if (_scroll !== document.body) y += _scroll.scrollTop;
            y = y - wrap.offsetTop;
            set_y(dragging, y);
            for (var j = drIdx; j < list.length; j++) {
              list[j].setAttribute("drag_after", "true");
            }
            setTimeout(function() {
              wrap.setAttribute("sorting", "true");
            }, 10);

          })
        }
      })(i);
    }
  }

  function move(e) {
    e.preventDefault();
    var y;
    var cy;
    if (_mobile) {
      cy = e.touches[0].clientY;
      y = e.touches[0].pageY;
    } else {
      cy = e.clientY;
      y = e.pageY;
    }
    if (cy > window.innerHeight - dragging.offsetHeight) _scroll.scrollTop += 10;
    else if (cy < dragging.offsetHeight) _scroll.scrollTop -= 10;
    if (_scroll !== document.body) y += _scroll.scrollTop;
    y = y - wrap.offsetTop;
    var adjust = -1;
    if (tarIdx < drIdx) adjust = 0;
    var ref_y = y - (dragging.offsetHeight / 2);
    set_y(dragging, ref_y);
    var rowIdx = Math.ceil(y / dragging.offsetHeight) + adjust;
    drIdx = (rowIdx < list.length) ? rowIdx : list.length - 1;
    drIdx = (drIdx < 0) ? 0 : drIdx;

    for (var j = 0; j < list.length; j++) {
      if (j < drIdx) list[j].setAttribute("drag_after", "false");
      else list[j].setAttribute("drag_after", "true");
    }
  }

  function up(e) {
    window.removeEventListener(handle.move, up);
    window.removeEventListener(handle.move, move);
    if (!moveable) return;
    else moveable = false;
    arr = [];
    dragging.setAttribute("fin", "true");
    setTimeout(function() {
      var adjust = 0;
      if (tarIdx < drIdx) adjust = -1;
      set_y(dragging, dragging.offsetHeight * (drIdx + adjust));
      setTimeout(function() {
        dragging.removeAttribute("fin");
        var f = false;
        for (var k = 0; k < list.length - 1; k++) {
          list[k].setAttribute("dragging", "false")
          list[k].setAttribute("drag_after", "false");
          if (k == drIdx) {
            list[list.length - 1].setAttribute("dragging", "false")
            list[list.length - 1].setAttribute("drag_after", "false");
            remove_y(list[list.length - 1]);
            arr.push(list[list.length - 1].cloneNode(true));
            f = true;
          }
          arr.push(list[k].cloneNode(true));
        }
        if (!f) {
          list[list.length - 1].setAttribute("dragging", "false")
          list[list.length - 1].setAttribute("drag_after", "false");
          remove_y(list[list.length - 1]);
          arr.push(list[list.length - 1].cloneNode(true));
          f = true;
        }
        wrap.innerHTML = "";
        for (k = 0; k < arr.length; k++) {
          if (arr[k].style.display != "none") wrap.appendChild(arr[k]);
        }
        init();
        wrap.style.height = "auto";
      }, 300)
    }, 10)
  }

  function init() {
    set_e();
    moveable = true;
  }
  this.init = init;

  function set_y(elem, y) {
    elem.style.transform = "translate3d(0, " + y + "px, 0)";
    elem.style.webkitTransform = "translate3d(0, " + y + "px, 0)";
  }

  function remove_y(elem) {
    elem.style.transform = "";
    elem.style.webkitTransform = "";
  }
  //---	for mobile drag | http://detectmobilebrowsers.com/	
  function mobileCheck() {
    var check = false;
    (function(a) {
      if (/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i.test(a) || /1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i.test(a.substr(0, 4))) check = true
    })(navigator.userAgent || navigator.vendor || window.opera);
    return check;
  }
}
</script>
</body>
</html>