<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_AdminActions {

	public $path = 'user/';

	public $imageWidth = 200;
	public $imageHeight = 200;

	public $imageThumbWidth = 60;
	public $imageThumbHeight = 60;

	public $searchFields = [
		'name' => 'Nome',
		'email' => 'Email'
	];

	public function __construct()
	{
		parent::__construct();
	}
}
