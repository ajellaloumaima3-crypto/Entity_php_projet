<?php
namespace App\Form;
use App\Entity\Tache;
use App\Entity\Etudiant;
use App\Entity\Projet;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TacheType extends AbstractType
{
    public function buildForm(FormBuilderInterface $b, array $options): void
    {
        $b->add('titre')->add('description')
            ->add('priorite', ChoiceType::class, ['choices' => array_combine(Tache::PRIORITES, Tache::PRIORITES)])
            ->add('statut', ChoiceType::class, ['choices' => array_combine(Tache::STATUTS, Tache::STATUTS)])
            ->add('echeance', null, ['label' => 'Échéance'])
            ->add('projet', EntityType::class, ['class' => Projet::class, 'choice_label' => 'titre'])
            ->add('responsable', EntityType::class, ['class' => Etudiant::class, 'choice_label' => 'nomComplet', 'required' => false, 'placeholder' => 'Non affectée']);
    }
    public function configureOptions(OptionsResolver $r): void
    {
        $r->setDefaults(['data_class' => Tache::class]);
    }
}
