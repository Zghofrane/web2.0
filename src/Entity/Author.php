<?php

namespace App\Entity;

use App\Repository\AuthorRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: AuthorRepository::class)]
class Author
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }
/*******************************************************/ 

    #[ORM\Column(length:255)]
    private?string $userName=null;

    public function getUserName(): ?string
    { 
        return $this->userName;
    }
    public function setUserName(): ?string {
        $this->userName=$userName;
         return $this;
    }
/*******************************************************/ 
     #[ORM\Column(length:255)]
    private?string $email=null;
      public function getEmail(): ?string
    { 
        return $this->email;
    }
    public function setEmail(): ?string{
        $this->email=$email;
        return $this;

    }
}
