<?php

// src/Form/ApprovisionnementType.php
namespace App\Form;

use App\DTO\ApprovisionnementDTO;
use App\Entity\Fournisseur;
use App\Entity\Medicament;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\MoneyType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ApprovisionnementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // Section Fournisseur
            ->add('fournisseur', EntityType::class, [
                'class' => Fournisseur::class,
                'choice_label' => 'nomSociete',
                'placeholder' => '-- Choisir un fournisseur existant --',
                'required' => false,
            ])
            ->add('nouveauFournisseurNom', TextType::class, [
                'label' => 'Ou nom du nouveau fournisseur',
                'required' => false,
            ])

            // Section Médicament
            ->add('medicament', EntityType::class, [
                'class' => Medicament::class,
                'choice_label' => 'nomCommercial',
                'placeholder' => '-- Choisir un médicament existant --',
                'required' => false,
            ])
            ->add('nouveauMedicamentNom', TextType::class, [
                'label' => 'Ou nom du nouveau médicament',
                'required' => false,
            ])
            ->add('forme', ChoiceType::class, [
                'required' => false,
                'label' => 'Forme / Conditionnement',
                'placeholder' => 'Choisir une forme ou unité...',
                'choices' => [
                    // 'Vaccins & Immunologie' => [
                    //     'Vaccin injectable (flacon)' => 'Vaccin injectable',
                    //     'Vaccin lyophilisé + solvant' => 'Vaccin lyophilisé',
                    //     'Vaccin buvable (eau de boisson)' => 'Vaccin buvable',
                    //     'Vaccin en spray / nébulisation' => 'Vaccin spray',
                    //     'Vaccin oculo-nasal (goutte)' => 'Vaccin oculo-nasal',
                    //     'Vaccin in ovo' => 'Vaccin in ovo',
                    //     'Sérum / Immunoglobulines' => 'Sérum',
                    // ],
                    // 'Voie orale' => [
                    //     'Comprimé' => 'Comprimé',
                    //     'Comprimé appétent' => 'Comprimé appétent',
                    //     'Gélule / Capsule' => 'Gélule',
                    //     'Pâte orale (seringue)' => 'Pâte orale',
                    //     'Solution / Suspension buvable' => 'Solution buvable',
                    //     'Sirop' => 'Sirop',
                    //     'Poudre orale' => 'Poudre orale',
                    //     'Poudre soluble (eau de boisson)' => 'Poudre soluble',
                    //     'Granulés' => 'Granulés',
                    //     'Bolus (ruminants)' => 'Bolus',
                    // ],
                    // 'Voie injectable' => [
                    //     'Solution injectable' => 'Solution injectable',
                    //     'Suspension injectable' => 'Suspension injectable',
                    //     'Émulsion injectable' => 'Émulsion injectable',
                    //     'Poudre et solvant pour suspension injectable' => 'Poudre pour suspension injectable',
                    //     'Implant sous-cutané' => 'Implant',
                    // ],
                    // 'Voie cutanée & Externe' => [
                    //     'Spot-on (pipette)' => 'Spot-on',
                    //     'Pour-on (ligne du dos)' => 'Pour-on',
                    //     'Spray / Solution pour pulvérisation' => 'Spray',
                    //     'Collier antiparasitaire' => 'Collier',
                    //     'Shampooing' => 'Shampooing',
                    //     'Pommade / Crème / Gel' => 'Pommade',
                    //     'Poudre cutanée / Poudrage' => 'Poudre cutanée',
                    //     'Solution pour bain (balnéation)' => 'Solution pour bain',
                    // ],
                    // 'Voies spécifiques' => [
                    //     'Collyre / Pommade ophtalmique' => 'Ophtalmique',
                    //     'Gouttes / Gel auriculaire' => 'Auriculaire',
                    //     'Suspension intramammaire (seringue)' => 'Intramammaire',
                    //     'Dispositif intra-vaginal / Oblet' => 'Intra-vaginal',
                    //     'Prémélange médicamenteux' => 'Prémélange médicamenteux',
                    //     'Lanière / Bande (apiculture)' => 'Lanière',
                    // ],
                    'Conditionnements & Unités (Vrac / Liquides / Solides)' => [
                        'Kilogramme (Kg)' => 'Kg',
                        'Gramme (g)' => 'g',
                        'Litre (L)' => 'Litre',
                        'Millilitre (ml)' => 'ml',
                        'Sac' => 'Sac',
                        'Bidon' => 'Bidon',
                        'Flacon' => 'Flacon',
                        'Ampoule' => 'Ampoule',
                        'Boîte / Carton' => 'Boîte',
                        'Sachet' => 'Sachet',
                        'Seringue' => 'Seringue',
                        'Dose' => 'Dose',
                        'Unité / Pièce' => 'Unité',
                    ],
                ],
            ])
            ->add('prixUnitaire', MoneyType::class, ['currency' => 'XAF', 'required' => false])

            // Section Lot & Entrée
            ->add('numeroLot', TextType::class,
             ['label' => 'N° de Lot']
             )
            ->add('dateExpiration', DateType::class, [
                'widget' => 'single_text',
                'label' => 'Date d\'expiration'
            ])
            ->add('quantite', IntegerType::class, ['label' => 'Quantité reçue'])
            ->add('prixAchatUnitaire', MoneyType::class, ['currency' => 'XAF', 'label' => 'Prix d\'achat unitaire'])
            ->add('numeroFacture', TextType::class, ['required' => false, 'label' => 'N° Facture']);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ApprovisionnementDTO::class,
        ]);
    }
}
