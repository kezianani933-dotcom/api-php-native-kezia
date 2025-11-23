<?php
namespace Src\Controllers; 
class VersionController extends BaseController {
  public function show() 
    { $this->ok(['version' => 'v10.1.5']); 
}
 
}