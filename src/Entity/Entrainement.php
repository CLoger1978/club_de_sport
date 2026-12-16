<?php

namespace App\Entity;

use App\Repository\EntrainementRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: EntrainementRepository::class)]
class Entrainement
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $titre = null;

    #[ORM\Column(type: Types::DATETIME_MUTABLE)]
    private ?\DateTime $dateHeure = null;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class, inversedBy: 'entrainements')]
    #[ORM\JoinTable(
        name: 'entrainement_nageur',
        joinColumns: [new ORM\JoinColumn(name: 'entrainement_id', referencedColumnName: 'id', onDelete: 'CASCADE')],
        inverseJoinColumns: [new ORM\JoinColumn(name: 'nageur_id', referencedColumnName: 'id', onDelete: 'CASCADE')],
    )]
    private Collection $nageurs;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class)]
    #[ORM\JoinTable(
        name: 'entrainement_entraineur',
        joinColumns: [new ORM\JoinColumn(name: 'entrainement_id', referencedColumnName: 'id', onDelete: 'CASCADE')],
        inverseJoinColumns: [new ORM\JoinColumn(name: 'entraineur_id', referencedColumnName: 'id', onDelete: 'CASCADE')],
    )]
    private Collection $entraineurs;

    public function __construct()
    {
        $this->nageurs = new ArrayCollection();
        $this->entraineurs = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTitre(): ?string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): static
    {
        $this->titre = $titre;

        return $this;
    }

    public function getDateHeure(): ?\DateTime
    {
        return $this->dateHeure;
    }

    public function setDateHeure(\DateTime $dateHeure): static
    {
        $this->dateHeure = $dateHeure;

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getNageurs(): Collection
    {
        return $this->nageurs;
    }

    public function addNageur(User $nageur): static
    {
        if (!$this->nageurs->contains($nageur)) {
            $this->nageurs->add($nageur);
        }

        return $this;
    }

    public function removeNageur(User $nageur): static
    {
        $this->nageurs->removeElement($nageur);

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getEntraineurs(): Collection
    {
        return $this->entraineurs;
    }

    public function addEntraineur(User $entraineur): static
    {
        if (!$this->entraineurs->contains($entraineur)) {
            $this->entraineurs->add($entraineur);
        }

        return $this;
    }

    public function removeEntraineur(User $entraineur): static
    {
        $this->entraineurs->removeElement($entraineur);

        return $this;
    }
}
