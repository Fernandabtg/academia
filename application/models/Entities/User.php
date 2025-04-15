<?php
namespace Entities;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

/**
 * @Entity(repositoryClass="Entities\UserRepository")
 * @Table(name="admin_users")
 **/
class User extends Base
{

    /**
    * @Column(type="string")
    **/
    private $password;

    /**
    * @Column(type="string")
    **/
    private $name;

    /**
    * @Column(type="string", unique=true)
    **/
    private $email;

    /**
    * @Column(type="string", nullable=true)
    **/
    private $picture;

    /**
    * @Column(type="text")
    **/
    private $bio;

    /**
     * @ManyToMany(targetEntity="Module", inversedBy="users")
     * @JoinTable(name="user_module_access")
     * @OrderBy({"sequence" = "ASC"})
     */
    private $modules;

    /**
    * @Column(type="boolean")
    */
    private $sistemas = false;

    public function __construct()
    {
        parent::__construct();
        $this->modules = new ArrayCollection();
    }

    public function getModules()
    {
        return $this->modules;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function setPassword($password)
    {
        $this->password = \password_hash($password, PASSWORD_BCRYPT, ["cost" => 12]);
        return $this;
    }

    public function getMat()
    {
        return htmlspecialchars($this->mat, ENT_QUOTES, 'UTF-8');
    }

    public function setMat($mat)
    {
        $this->mat = $mat;

        return $this;
    }

    public function getName()
    {
        return htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8');
    }

    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    public function getEmail()
    {
         return htmlspecialchars($this->email, ENT_QUOTES, 'UTF-8');
    }

    public function setEmail($email)
    {
        $this->email = $email;

        return $this;
    }

    public function verifyPassword($password)
    {
        return \password_verify($password, $this->password);
    }

    /**
     * Gets the value of bio.
     *
     * @return mixed
     */
    public function getBio()
    {
         return htmlspecialchars($this->bio, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sets the value of bio.
     *
     * @param mixed $bio the bio
     *
     * @return self
     */
    public function setBio($bio)
    {
        $this->bio = $bio;

        return $this;
    }

    /**
     * Gets the value of picture.
     *
     * @return mixed
     */
    public function getPicture()
    {
        return htmlspecialchars($this->picture, ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sets the value of picture.
     *
     * @param mixed $picture the picture
     *
     * @return self
     */
    public function setPicture($picture)
    {
        $this->picture = $picture;

        return $this;
    }


    public function hasPicture(){
        return !empty($this->picture);
    }


    public function getPictureUrl($small = false)
    {

        if(empty($this->picture))
            return base_url().GTS_CONFIG_ENV['logo_img'];


        $url = base_url().'uploads/user/';

        if($small){
            $url .= 'small/';
        }

        return $url .= $this->getPicture();
    }


    public function verifyAccess(Module $module){
        return $this->modules->contains($module);
    }

    public function modulesClear(){
        $this->modules->clear();
        return $this;
    }

    public function setModules(ArrayCollection $modules){
        $this->modules->clear();
        $this->modules = $modules;
        return $this;
    }


    public function getFirstModule(){

        foreach($this->getModules() as $module){
            return $module;
        }

        return null;
    }

    public function hasAccessSistemas()
    {
        return $this->sistemas;
    }

    public function setSistemas($sistemas)
    {
        $this->sistemas = $sistemas;

        return $this;
    }
}

class UserRepository extends BaseRepository
{
}
