# Documentation Technique du Projet : Evolution Game

Voici la structure de base de la classe principale de nos personnages. Nous utilisons **Mermaid** pour garantir que la documentation reste versionnable via Git.

## Diagramme de Classe des Héros

```mermaid
classDiagram
    class Character {
        +String name
        +int health
        +int stamina
        +takeDamage(amount)
        +train()
    }

    class SpiderMan {
        +float webFluidLevel
        +swing()
        +senseDanger()
    }

    class Bakugo {
        +float sweatExplosiveness
        +explode()
        +flyWithBlasts()
    }

    Character <|-- SpiderMan : Inherits
    Character <|-- Bakugo : Inherits
```