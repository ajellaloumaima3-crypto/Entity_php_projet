<?php
namespace App\Form;
use App\Entity\Etudiant;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class EtudiantType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $options): void
    {
        $b->add('nom')->add('prenom', null, ['label' => 'Prénom'])->add('email');
    }
    public function configureOptions(OptionsResolver $r): void
    {
        $r->setDefaults(['data_class' => Etudiant::class]);
    }
}
