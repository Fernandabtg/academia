<?php
namespace Entities;


use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\ORM\EntityRepository;

abstract class Base
{

    CONST INACTIVED = 0;
    CONST ACTIVED = 1;
    CONST DELETED = 3;

    /**
    * @Id
    * @GeneratedValue
    * @Column(type="integer")
    **/
    protected $id;

    /**
    * @Column(type="datetime", nullable=false)
    **/
    protected $date_created = null;

    /**
    * @Column(type="datetime", nullable=true)
    **/
    protected $date_updated = null;

    /**
    * @Column(type="smallint", nullable=false)
    **/
    protected $status = self::ACTIVED;

    /**
     * @ManyToOne(targetEntity="User")
     */
    protected $owner = null;

    public function __construct() {
        $this->date_created = new \DateTime();
        $this->date_updated = new \DateTIme();
    }

    public function deleteEntry(){
        $this->status = self::DELETED;
        return;
    }

    public function isEqualPrint($method, Base $obj, $print)
    {

        if(!$this->$method()){
            return '';
        }

        if($this->$method()->getId() === $obj->getId()){
            return $print;
        }

        return '';
    }

    public function getId()
    {
        return $this->id;
    }

    public function getDateCreated()
    {
        return $this->date_created;
    }

    public function isActive()
    {
        return $this->status == Base::ACTIVED;
    }

    public function getOwner()
    {
        return $this->owner;
    }

    public function isDeleted()
    {
        return $this->status == Base::DELETED;
    }

    public function setOwner($owner)
    {
        $this->owner = $owner;

        return $this;
    }

    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }

    public function setDateCreated($date_created)
    {
        $this->date_created = $date_created;

        return $this;
    }


    public function getDateUpdated()
    {
        return $this->date_updated;
    }

 
    public function setDateUpdated($date_updated)
    {
        $this->date_updated = $date_updated;

        return $this;
    }


    public function getStatus()
    {
        return $this->status;
    }


    public function setStatus($status)
    {
        $this->status = $status;

        return $this;
    }

    public function getStatusHtml()
    {
        switch ($this->status) {
            case self::ACTIVED:
                return '<span class="label label-success">Ativo</span>';
            case self::INACTIVED:
                return '<span class="label label-warning">Inativo</span>';
            default:
                return '<span class="label label-danger">Deletado</span>';
        }
    }

    public function getDateCreatedFormated()
    {
        return $this->getDateCreated()->format('d/m/Y H:i');
    }

    public function getDateCreatedFormatedDat()
    {
        return $this->getDateCreated()->format('d/m/Y');
    }

    public function getDateCreatedFormatedDat2()
    {
        return $this->getDateCreated()->format('Y-m-d');
    }

    public function switchStatus()
    {
        $this->status = !$this->status;
        return;
    }

    public function getDateCreatedWithHours()
    {
        return $this->getDateCreated()->format('d/m/Y H:i');
    }



    public function getDateCreatedApresentation()
    {

        // $monthPt = \translate(strftime("%B", $this->getDateCreated()->getTimeStamp()));

        return strftime("%d, %B de %Y", $this->getDateCreated()->getTimeStamp());
    }

    public function getDateCreatedTimeFormat()
    {
        return $this->getDateCreated()->format('Y-m-dTH:i:s.u');
    }

    public function activeClosure()
    {
        $closure = function($param) {
            return $param->isActive();
        };

        return $closure;
    }

    public function getCountSimulacao(){
        return $this->getSimulacao()->filter($this->activeClosure())->count();
    }

    
    public function attDateUpdated(){
        $this->setDateUpdated(new \DateTime());
        return;
    }


}

class BaseRepository extends EntityRepository
{
    public function getActiveEntries($offset = 0, $limit = 30, $order = ['date_created' => 'DESC'])
    {
        return $this->findBy(['status' => Base::ACTIVED], $order, $limit, $offset);
    }

    public function getInactiveEntries($offset = 0, $limit = 30, $order = ['date_created' => 'DESC'])
    {
        return $this->findBy(['status' => Base::INACTIVED], $order, $limit, $offset);
    }

    public function getVisibleEntries($offset = 0, $limit = 30, $order = ['date_created' => 'DESC'])
    {
        return $this->findBy(['status' => [Base::ACTIVED, Base::INACTIVED]], $order, $limit, $offset);
    }

    public function findActive($order = ['date_created' => 'DESC']){
        return $this->findBy(['status' => Base::ACTIVED], $order);
    }

    public function getVisibleEntriesMedico(Medico $medico, $offset = 0, $limit = 30, $order = ['date_created' => 'DESC'])
    {
        return $this->findBy(['owner_medico' => $medico, 'status' => [Base::ACTIVED, Base::INACTIVED]], $order, $limit, $offset);
    }

    public function findByActivesNot($ids, $limit = null)
    {


        $qb = $this->createQueryBuilder('object');
        $qb->where('object.status = :active');

        if(!empty($ids)){
            $qb->andWhere("object.id NOT IN(".implode(',',$ids).")");
        }

        $qb->setParameter('active', Base::ACTIVED)
           ->orderBy('object.date_created', 'DESC');


        if($limit !== null){
            $qb->setMaxResults($limit);
        }

        return $qb->getQuery()->getResult();
    }


    public function getCountMedico(Medico $medico)
    {
        $qb = parent::createQueryBuilder('object');

        $qb->select('count(object)');
        $qb->innerJoin('object.medico', 'medico');
        $qb->where("object.status = :actived OR object.status = :inactived");
        $qb->andWhere('medico.id = :medico_id');
        $qb->setParameter("medico_id", $medico->getId());
        $qb->setParameter("actived", Base::ACTIVED);
        $qb->setParameter("inactived", Base::INACTIVED);

        return $qb->getQuery()->getSingleScalarResult();
    }

    public function getCount()
    {
        $qb = parent::createQueryBuilder('object');

        $qb->select('count(object)');
        $qb->where("object.status = :actived OR object.status = :inactived");
        $qb->setParameter("actived", Base::ACTIVED);
        $qb->setParameter("inactived", Base::INACTIVED);

        return $qb->getQuery()->getSingleScalarResult();
    }

    public function getCountActives()
    {
        $qb = parent::createQueryBuilder('object');

        $qb->select('count(object)');
        $qb->where("object.status = :actived");
        $qb->setParameter("actived", Base::ACTIVED);

        return $qb->getQuery()->getSingleScalarResult();
    }



    public function getCountWithParams($field, $criteria)
    {
        $qb = parent::createQueryBuilder('object');

        $qb->select('count(object)');
        $qb->where("object.status = :actived OR object.status = :inactived");
        $qb->andWhere("object.".$field."  '%{$criteria}%' ");
        $qb->setParameter("actived", Base::ACTIVED);
        $qb->setParameter("inactived", Base::INACTIVED);

        return $qb->getQuery()->getSingleScalarResult();
    }

    public function searchInAllColumns($criteria, $onlyVisibles = false, $offset = null, $limit = null)
    {
        $columns = $this->getClassMetadata()->getColumnNames();
        $columns = array_flip($columns);

        unset($columns['password'], $columns['date_updated'], $columns['status']);

        $queryBuilder = parent::createQueryBuilder('object');

        $whereString = "";

        $queryBuilder->select('object');

        foreach ($columns as $column => $index) {
            $whereString .= "object.".$column." LIKE '%{$criteria}%' OR ";
        }

        $whereString = substr($whereString, 0, -4);

        if($onlyVisibles)
        {
            $whereString .= "AND object.status IN (".Base::ACTIVED.",".Base::INACTIVED.")";
        }

        $queryBuilder->where($whereString);

        if($offset)
            $queryBuilder->setFirstResult($offset);

        return ['objects' => $queryBuilder->setMaxResults($limit)->getQuery()->execute(),
                'count' => count($queryBuilder->setMaxResults(null)->getQuery()->getScalarResult()) ];
    }



    public function search($column, $criteria, $offset = null, $limit = null, $onlyVisibles = true)
    {

        $queryBuilder = parent::createQueryBuilder('object');

        $whereString = "";

        $queryBuilder->select('object');

        $whereString .= "object.".$column." LIKE '%{$criteria}%' ";

        if($onlyVisibles)
        {
            $whereString .= "AND object.status IN (".Base::ACTIVED.",".Base::INACTIVED.")";
        }

        $queryBuilder->where($whereString);

        if($offset)
            $queryBuilder->setFirstResult($offset);

        return ['objects' => $queryBuilder->setMaxResults($limit)->getQuery()->execute(),
                'count' => count($queryBuilder->setMaxResults(null)->getQuery()->getScalarResult()) ];
    }


    public function findBySlug($slug)
    {

        $qb = parent::createQueryBuilder('object');

        $urlTitle = \url_title(\convert_accented_characters($slug), '-', true);

        $qb->select('object');
        $qb->where("object.slug = :slug");
        $qb->andWhere("object.status = :actived");
        $qb->setParameter("actived", Base::ACTIVED);
        $qb->setParameter("slug", $urlTitle);


        $category = $qb->getQuery()->execute();

        if(empty($category))
            return null;
        else
            return $category[0];
    }


    public function generateSlug(Base $obj, $prefix = '')
    {

        $qb = parent::createQueryBuilder('obj');

        $urlTitle = \url_title(\convert_accented_characters($prefix.$obj->getTitle()), '-', true);

        $qb->select('obj');
        $qb->where("obj.slug = :slug");
        $qb->andWhere("obj.status = :actived");
        $qb->setParameter("actived", Base::ACTIVED);
        $qb->setParameter("slug", $urlTitle);

        $result = $qb->getQuery()->getResult();

        if(!empty($result)){
            foreach ($result as $key => $entity) {
                if($obj->getId() != $entity->getId()){
                    $dateCreated = $entity->getDateCreated();
                    $entity->setSlug($entity->getSlug().$dateCreated->format('-d-m-Y-H-i-s'));
                    $this->getEntityManager()->persist($entity);
                }
            }

            if(isset($dateCreated)){
                $this->getEntityManager()->flush();
            }
        }
        return $urlTitle;
    }
    public function findLike($criteria)
    {

        $qb = parent::createQueryBuilder('Tag');

        $qb->select("Tag");
        $qb->where("Tag.title LIKE '%{$criteria}%' ");
        $qb->andWhere("Tag.status = :actived");
        $qb->groupBy('Tag.id');
        $qb->setParameter("actived", Base::ACTIVED);

        return $qb->getQuery()->getResult();

    }


    public function findEntityByName($criteria)
    {

        $qb = parent::createQueryBuilder('Tag');

        $qb->select("Tag");
        $qb->where("LOWER(Tag.title) = LOWER(:criteria)");
        $qb->andWhere("Tag.status = :actived");
        $qb->setParameter("actived", Base::ACTIVED);
        $qb->setParameter("criteria", $criteria);

        $musics = $qb->getQuery()->getResult();

        if($musics){
            return $musics[0];
        }

        return null;

    }


    public function getObjetoPorCategoriaOuSubcategoria($categoria = null, $sub_categoria = null, $color = false){
        $qb = parent::createQueryBuilder('object');


        $qb->select('object')
           ->innerJoin('object.products', 'product')
           ->where('product.status = :active')
           ->andWhere('object.status = :active')
           ->orderBy('object.title', 'ASC');

        if(!empty($categoria)){
            $qb->innerJoin('product.category', 'category')
                ->andWhere('category.id = :id_categoria')
                ->setParameter('id_categoria', $categoria->getId());
        }

        if(!empty($sub_categoria)){
            $qb->innerJoin('product.sub_category', 'sub_category')
                ->andWhere('sub_category.id = :id_sub_categoria')
                ->setParameter('id_sub_categoria', $sub_categoria->getId());
        }


        $qb->setParameter('active', Base::ACTIVED);

        return $qb->getQuery()->execute();
    }


}
