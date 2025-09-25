<?php
namespace App\Repositories;

use App\Models\Schedule;

class ScheduleRepository
{

  public function getAll()
  {
    return schedule::all();
  }

  public function create(array $data)
  {
    return schedule::create($data);
  }

  public function update($id, array $data)
  {
    $schedule = schedule::findOrFail($id);
    $schedule->update($data);
    return $schedule;
  }

  public function destroy($id)
  {
    $schedule = schedule::findOrFail($id);
    $schedule->destroy($id);
    return $schedule;
  }

}