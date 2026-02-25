<?php
namespace App\Form;

use App\Entity\Achat;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;

class AchatType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('produit', ChoiceType::class, [
                'label' => 'Produit',
                'choices' => $options['produits'],
                'choice_label' => 'libelle',
                'choice_value' => 'id',
                'placeholder' => 'Choisir un produit',
            ])
            ->add('qteAchete', NumberType::class, [
                'label' => 'Quantité',
                'attr' => ['min' => 1],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Achat::class,
            'produits' => [],
        ]);
    }
}
