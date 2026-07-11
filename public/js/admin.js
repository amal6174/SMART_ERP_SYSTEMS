/*=================================
    Smart ERP Admin Dashboard JS
==================================*/

document.addEventListener("DOMContentLoaded", function () {

    /*==============================
        Sidebar Toggle
    ==============================*/

    const toggleBtn = document.getElementById("sidebarToggle");
    const sidebar = document.querySelector(".sidebar");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", function () {
            sidebar.classList.toggle("active");
        });
    }

    /*==============================
        Active Sidebar Menu
    ==============================*/

    const currentUrl = window.location.href;

    document.querySelectorAll(".sidebar .nav-link").forEach(link => {

        if (link.href === currentUrl) {

            link.classList.add("active");

        }

    });

    /*==============================
        Counter Animation
    ==============================*/

    document.querySelectorAll(".counter").forEach(counter => {

        const target = parseInt(counter.innerText);

        if (isNaN(target)) return;

        let count = 0;

        const speed = target / 100;

        const update = () => {

            count += speed;

            if (count < target) {

                counter.innerText = Math.floor(count);

                requestAnimationFrame(update);

            } else {

                counter.innerText = target;

            }

        };

        update();

    });

    /*==============================
        Tooltips
    ==============================*/

    const tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
    );

    tooltipTriggerList.map(function (tooltipTriggerEl) {

        return new bootstrap.Tooltip(tooltipTriggerEl);

    });

    /*==============================
        Toast Notification Demo
    ==============================*/

    console.log("Smart ERP Dashboard Loaded");

});



/*==============================
 Student Admission Chart
==============================*/

var studentOptions = {
    chart: {
        type: 'area',
        height: 350,
        toolbar: {
            show: false
        }
    },

    series: [{
        name: 'Students',
        data: [40, 60, 55, 80, 95, 120, 150, 170, 185, 200, 240, 280]
    }],

    colors: ['#2563eb'],

    stroke: {
        curve: 'smooth',
        width: 4
    },

    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: .6,
            opacityTo: .1
        }
    },

    xaxis: {
        categories: [
            'Jan','Feb','Mar','Apr','May','Jun',
            'Jul','Aug','Sep','Oct','Nov','Dec'
        ]
    }
};

new ApexCharts(
    document.querySelector("#studentChart"),
    studentOptions
).render();

/*==============================
 Attendance Chart
==============================*/

var attendanceOptions = {

    chart: {
        type: 'donut',
        height: 330
    },

    labels: [
        'Present',
        'Absent'
    ],

    series: [
        88,
        12
    ],

    colors: [
        '#22c55e',
        '#ef4444'
    ],

    legend: {
        position: 'bottom'
    }

};

new ApexCharts(

document.querySelector("#attendanceChart"),

attendanceOptions

).render();


var revenueOptions = {

chart:{
type:'bar',
height:320
},

series:[{

name:'Revenue',

data:[25000,30000,28000,45000,50000,60000]

}],

xaxis:{

categories:[
'Jan',
'Feb',
'Mar',
'Apr',
'May',
'Jun'
]

},

colors:['#16a34a']

};

new ApexCharts(

document.querySelector("#revenueChart"),

revenueOptions

).render();

// document.addEventListener("DOMContentLoaded", function () {

//     const menus = document.querySelectorAll('.collapse');

//     menus.forEach(menu => {

//         menu.addEventListener('show.bs.collapse', function () {

//             menus.forEach(otherMenu => {

//                 if (otherMenu !== menu) {

//                     bootstrap.Collapse.getOrCreateInstance(otherMenu).hide();

//                 }

//             });

//         });

//     });

// });

function deleteTrainer(button)
{

    let form = button.closest("form");

    Swal.fire({

        title:"Delete Trainer?",

        text:"You won't be able to revert this.",

        icon:"warning",

        showCancelButton:true,

        confirmButtonColor:"#d33",

        confirmButtonText:"Delete"

    }).then((result)=>{

        if(result.isConfirmed){

            form.submit();

        }

    });

}


function deleteCourse(button)
{

    let form = button.closest("form");

    Swal.fire({

        title: "Delete Course?",

        text: "This action cannot be undone.",

        icon: "warning",

        showCancelButton: true,

        confirmButtonColor: "#d33",

        confirmButtonText: "Delete"

    }).then((result)=>{

        if(result.isConfirmed){

            form.submit();

        }

    });

}


function deleteBatch(button)
{

let form=button.closest("form");

Swal.fire({

title:"Delete Batch?",

text:"This action cannot be undone.",

icon:"warning",

showCancelButton:true,

confirmButtonColor:"rgb(181, 126, 126)",

confirmButtonText:"Delete"

}).then((result)=>{

if(result.isConfirmed){
    

form.submit();


}

});

}