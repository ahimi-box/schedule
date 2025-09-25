<?php

namespace App\Services;

use App\Repositories\ScheduleRepository;
// use App\Repositories\PlaceRepository;

class ScheduleService
{
  protected $scheduleRepository;

  public function __construct(
    ScheduleRepository $scheduleRepository) 
  {
    $this->scheduleRepository = $scheduleRepository;
  }

  public function getAllSchedules()
  {
    return $this->scheduleRepository->getAll();
  }

  public function createSchedule(array $data)
  {
    return $this->scheduleRepository->create($data);
  }

  public function updateSchedule($id, array $data)
  {
    return $this->scheduleRepository->update($id, $data);
  }

  public function destroySchedule($id)
  {
    return $this->scheduleRepository->destroy($id);
  }

}