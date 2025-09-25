<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\ScheduleRequest;
use App\Services\ScheduleService;

class ScheduleController extends Controller
{
  protected $scheduleService;
  public function __construct(ScheduleService $scheduleService)
  {
    $this->scheduleService = $scheduleService;
  }

  public function index()
  {
    $schedules = $this->scheduleService->getAllSchedules();
    return view('schedules.index',['schedules' => $schedules]);
    // return response()->json(['schedules'=>$schedules]);
  }

  // public function create()
  // {

  // }

  public function store(ScheduleRequest $request)
  {
    if ($request->ajax()) {
      // 2重送信防止
      $request->session()->regenerateToken();
      $data = $this->scheduleService->createSchedule($request->validated());
      return response()->json($data);
    }
  }

  // public function show()
  // {

  // }

  // public function edit()
  // {
    
  // }

  public function update(ScheduleRequest $request)
  {
    if ($request->ajax()) {
      $id = $request->id;
      $data = $this->scheduleService->updateSchedule($id, $request->validated());
      return response()->json($data);
    }
  }

  public function destroy(Request $request)
  {
    $id = $request->id;
    $data = $this->scheduleService->destroySchedule($id);
    return response()->json($data);
  }

}
