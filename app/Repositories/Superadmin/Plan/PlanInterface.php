<?php
namespace App\Repositories\Superadmin\Plan;
interface PlanInterface {
    public function get();
    public function getActive();
    public function getFind($id);
    public function store($request);
    public function update($id,$request);
    public function delete($id);
    //new code 
    public function get1();
    public function getActive1();
    public function getFind1($id);
    public function store1($request);
    public function update1($id, $request);
    public function delete1($id);
}