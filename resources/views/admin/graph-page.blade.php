@extends('layout/admin-layout')
@section('space-work')
<div class="card">
   <div class="card-body">
       <h5 class="card-header">Bar Chart</h5>
       <div class="card-body">
           <canvas id="myChart" style="width= 400px"></canvas>
       </div>
      
       <script>
           const ctx = document.getElementById('myChart');
           //Capturar los datos del controlador
           const labels = {!! json_encode($labels) !!};
           const data = {!! json_encode($data) !!};


           //Aplicar las dos variables a nuestra gráfica
               new Chart(ctx, {
                   type: 'bar',
                   data: {
                       labels: labels,
                       datasets: [{
                           label: '# of Exam Marks',
                           data: data,
                           border: 1
                       }]
                   },
                   options: {
                       scale:{
                           y: {
                               beginAtZero: true
                           }
                       }
                   }
               });
      
           </Script>
   </div>
</div>
@endsection
