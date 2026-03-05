<?php

namespace App\Entity;

use App\Repository\PhotoRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\HttpFoundation\File\File;
use Symfony\Component\Validator\Constraints as Assert;
use Vich\UploaderBundle\Mapping\Annotation as Vich;

// @Vich\Uploadable dit à VichUploaderBundle : "cette entité gère un upload"
#[ORM\Entity(repositoryClass: PhotoRepository::class)]
#[Vich\Uploadable]
class Photo
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Le titre est obligatoire.')]
    private ?string $titre = null;

    #[ORM\Column(length: 500, nullable: true)]
    private ?string $description = null;

    // ── Champ FICHIER (non persisté en BDD) ──────────────────────────────
    // Vich utilise ce champ pour recevoir le fichier uploadé
    // "photoFile" correspond à la clé définie dans vich_uploader.yaml
    #[Vich\UploadableField(mapping: 'photos', fileNameProperty: 'imageName')]
    #[Assert\Image(
        maxSize: '2M',
        mimeTypes: ['image/jpeg', 'image/png', 'image/webp'],
        mimeTypesMessage: 'Seuls les formats JPG, PNG et WebP sont acceptés.'
    )]
    private ?File $photoFile = null;

    // ── Nom du fichier (persisté en BDD) ─────────────────────────────────
    // VichUploader stocke ici le nom généré automatiquement (ex: 6a3f9b2c1d.jpg)
    #[ORM\Column(length: 255, nullable: true)]
    private ?string $imageName = null;

    // ── Date de mise à jour ───────────────────────────────────────────────
    // OBLIGATOIRE avec VichUploader : il met à jour ce champ à chaque upload
    // pour forcer Doctrine à détecter le changement d'entité
    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    // ===== GETTERS & SETTERS =====

    public function getId(): ?int { return $this->id; }

    public function getTitre(): ?string { return $this->titre; }
    public function setTitre(string $titre): static { $this->titre = $titre; return $this; }

    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $description): static { $this->description = $description; return $this; }

    // Setter du fichier : met à jour updatedAt pour forcer la détection par Doctrine
    public function setPhotoFile(?File $photoFile = null): void
    {
        $this->photoFile = $photoFile;

        if (null !== $photoFile) {
            // Forcer Doctrine à détecter un changement sur l'entité
            $this->updatedAt = new \DateTimeImmutable();
        }
    }

    public function getPhotoFile(): ?File { return $this->photoFile; }

    public function getImageName(): ?string { return $this->imageName; }
    public function setImageName(?string $imageName): static { $this->imageName = $imageName; return $this; }

    public function getUpdatedAt(): ?\DateTimeImmutable { return $this->updatedAt; }
    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static { $this->updatedAt = $updatedAt; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }
}