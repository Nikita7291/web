# Диаграммы классов

В каталоге находятся PlantUML-диаграммы трёх реализованных шаблонов:

- [Singleton](singleton.puml) — единственный объект Settings.
- [Factory Method](factory.puml) — маршрутизатор создаёт Users из пяти объектов User.
- [MVC](mvc.puml) — Controller связывает Router, модель, декораторы и MarkdownView.

## Singleton

~~~mermaid
classDiagram
    class Settings {
      -static instance
      -items
      +get()
      +__get(key)
      +__set(key,value)
    }
~~~

## Factory Method

~~~mermaid
classDiagram
    Router <|-- User
    Router <|-- Collection
    Collection <|-- Users
    Router ..> Users : creates
    Users o-- "5" User
~~~

## MVC

~~~mermaid
classDiagram
    Controller --> Router
    Controller --> Users
    Users o-- "5" User
    DecoratorFactory <|-- UserDecorator
    DecoratorFactory <|-- UsersDecorator
    Controller --> MarkdownView
    MarkdownView --> DecoratorFactory
~~~

## Просмотр и генерация

Откройте любой .puml в Visual Studio Code с расширением PlantUML либо используйте расширение [php-class-diagram](https://marketplace.visualstudio.com/items?itemName=smeghead7.php-class-diagram), которое запускает генератор из контекстного меню каталога.

Команды генерации из PHP-исходников находятся в [инструкции лабораторной](../../README.md).
