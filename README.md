


## Project Setup
```
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan app:initial-plato-data-pull
cp -r public/services_consultation_icons storage/app/public/
```
## Usage

#### Unit Test by Sepcific Test
````
vendor/bin/phpunit --filter {TestFileName}
vendor/bin/phpunit --filter {TestFileName}::{functionName}
````

#### Test with group

````
Added code above function

/**
* @group Unit
*/
function test_can_test(): void
{

}

vendor/bin/phpunit --filter {TestFileName} --group {GroupName} --testdox
````

#### View tested all of the function name
````
vendor/bin/phpunit --filter {TestFileName} --testdox 
````

## Stub Cmd


#### Create Service Command
```
CMD: php artisan make:service-component {FileName} {path}

Eg: php artisan make:service-component Admin/Member Web
Eg: php artisan make:service-component API/Member API

//php artisan make:export Unit/UnitExport
//php artisan make:export Unit/UnitImportSampleExport
//php artisan make:import Unit/UnitImport
//php artisan make:request Admin/UnitRequest
//php artisan make:seeder UnitSeeder

Generate: (15) Files
- app/Models/Member.php
- database/migrations/0001_01_01_000000_create_members_table.php
- database/factories/MemberFactory.php
- app/Http/Interfaces/Repositories/Admin/MemberRepositoryInterface.php
- app/Http/Interfaces/Services/Admin/MemberServiceInterface.php
- app/Http/Repositories/Admin/MemberRepository.php
- app/Http/Services/Admin/MemberService.php
- app/Providers/Web/BindMemberRepositoryServiceProvider.php
- app/Providers/Web/BindMemberServiceServiceProvider.php
- app/Http/Controllers/Admin/MemberController.php
- resources/views/admin/members/create.blade.php
- resources/views/admin/members/edit.blade.php
- resources/views/admin/members/form.blade.php
- resources/views/admin/members/index.blade.php
- resources/views/admin/members/show.blade.php


Manual add in bootstrap/providers.php

return [
    ....
    App\Providers\Web\BindMemberRepositoryServiceProvider::class,
    App\Providers\Web\BindMemberServiceServiceProvider::class,
    ....
]
```

#### Create Interface
````
CMD: php artisan make:interface {RepositoryName}

Eg: php artisan make:interface Repositories/Admin/AdminRepository
Eg: php artisan make:interface Services/Admin/AdminService

Generate: (1) Files
- app/Http/Interfaces/Services/Admin/MemberServiceInterface.php
````

#### Create Repository
````
CMD: php artisan make:repository {RepositoryName} {type}

Eg: php artisan make:repository Admin/Member Web

Generate: (1) Files
- app/Http/Repositories/Admin/MemberRepository.php
````

#### Create Service
````
CMD: php artisan make:service {ServiceName}

Eg: php artisan make:service Admin/Admin

Generate: (1) Files
- app/Http/Services/Admin/MemberService.php
````

#### Create Service Provider
````
CMD: php artisan make:service-provider {FileName} {type} {path}

Eg: php artisan make:service-provider Admin/AdminRepository Repositories Admin
Eg: php artisan make:service-provider Admin/AdminService Services Admin

Eg: php artisan make:service-provider API/AdminRepository Repositories API
Eg: php artisan make:service-provider API/AdminService Services API

Generate: (1) Files
- app/Providers/Web/BindMemberRepositoryServiceProvider.php
````

#### Create Web Controller
````
CMD: php artisan make:web-controller {ModelName}Controller {ModelName}

Eg: php artisan make:web-controller MemberController Member

Generate: (1) Files
- app/Http/Controllers/Admin/MemberController.php
````

#### Create CRUD View
````
CMD: php artisan make:crud-view Admin/{ModelName}

Eg: php artisan make:crud-view Admin/Members

Generate: (5) Files
- resources/views/admin/members/create.blade.php
- resources/views/admin/members/edit.blade.php
- resources/views/admin/members/form.blade.php
- resources/views/admin/members/index.blade.php
- resources/views/admin/members/show.blade.php
````

#### Date Picker
https://www.daterangepicker.com/


#### Plato Serice to get inital data
getProviders
getOnlineApptBookingList

#### FCM
## Topics
- news_topic
- system_topic

### Subscribe all of the existing users
## FcmService()->sendTopicNotification

