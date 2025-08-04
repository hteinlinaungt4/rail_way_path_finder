<?php
namespace App\Repositories\Contracts;


interface BaseRepository{
    public function find($id);

    public function destory($id);

    public function create(array $data);

    public function update(array $data,$id);
}
