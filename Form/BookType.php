
<?php
/*
namespace App\Form;

use App\Entity\Book;
use App\Entity\Author;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
class Booktype extends AbstractType{
 public function buildForm( FormBuilderInterface $builder , array $option):void
  {  $builder
        ->add('tittle')
        ->add ('publication date', DateType::class,['weidget'=>'single_text',])
        ->add('enabled' , CheckBoxType::class , ['required'=>'false',])
        ->add('author', EntityType::class , ['class'=>Author::class,'choice_label'=>'username'])
        ->add('submit' , SubmitType::class , ['label'=>'save book',]);
  }
   public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Book::class,
        ]);
    }
}*/