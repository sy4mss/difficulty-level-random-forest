@extends('layouts.default')
@section('content')
<div class="grid grid-rows-3 grid-flow-col gap-4 px-4 py-4 leading-10">
    <div class="p-4 w-full bg-fuchsia-900 rounded-xl row-span-3">&nbsp;</div>
    <div class="p-4 w-full bg-fuchsia-800 rounded-xl col-span-2">&nbsp;</div>
    <div class="p-4 w-full bg-fuchsia-700 rounded-xl row-span-2 col-span-2">&nbsp;</div>
    
</div>
<div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 w-full max-w-sm">
    <h2 class="text-lg font-semibold text-slate-800 mb-4">Distribusi Klasifikasi</h2>

    <!-- Grafik Bar Soal Mudah -->
    <div class="mb-4">
        <div class="flex justify-between mb-1">
            <span class="text-sm font-medium text-emerald-600">Mudah</span>
            <span class="text-sm font-medium text-emerald-600"> Soal</span>
        </div>
        <div class="w-full bg-slate-200 rounded-full h-3">
            <div class="bg-emerald-500 h-3 rounded-full" style="width:100 : 0 }}%"></div>
        </div>
    </div>

    <!-- Grafik Bar Soal Sedang -->
    <div class="mb-4">
        <div class="flex justify-between mb-1">
            <span class="text-sm font-medium text-amber-500">Sedang</span>
            <span class="text-sm font-medium text-amber-500"> Soal</span>
        </div>
        <div class="w-full bg-slate-200 rounded-full h-3">
            <div class="bg-amber-400 h-3 rounded-full" style="width:100 : 0 }}%"></div>
        </div>
    </div>

    <!-- Grafik Bar Soal Sulit -->
    <div class="mb-4">
        <div class="flex justify-between mb-1">
            <span class="text-sm font-medium text-rose-500">Sulit</span>
            <span class="text-sm font-medium text-rose-500"> Soal</span>
        </div>
        <div class="w-full bg-slate-200 rounded-full h-3">
            <div class="bg-rose-500 h-3 rounded-full" style="width: * 50 : 50 }}%"></div>
        </div>
    </div>
</div>
<!---->
@endsection