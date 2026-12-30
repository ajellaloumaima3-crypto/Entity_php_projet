<?php
namespace App\Form;
use App\Entity\Projet;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ProjetType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $options): void
    {
        $b->add('titre')->add('description')->add('dateDebut', null, ['label' => 'Date de début'])->add('dateLimite', null, ['label' => 'Date limite']);
    }
    public function configureOptions(OptionsResolver $r): void
    {
        $r->setDefaults(['data_class' => Projet::class]);
    }
}
