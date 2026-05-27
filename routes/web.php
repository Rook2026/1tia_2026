<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SocialController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ExpertController;
use App\Http\Controllers\ExpertAuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InterestController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\ReviewController;


////// FRONTEND CONTROLLER
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/home1', [FrontendController::class, 'home1'])->name('home1');

Route::get('/about', [FrontendController::class, 'about'])->name('about');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact/send', [FrontendController::class, 'contactSend'])->name('contact.send');
Route::get('/services', [FrontendController::class, 'services'])->name('services');
Route::get('service/details/{domain}', [FrontendController::class, 'domainDetails'])->name('domain.details');
Route::get('/blogs', [FrontendController::class, 'blogs'])->name('blogs');
Route::get('/blog/{article?}', [FrontendController::class, 'blogDetails'])->name('blog.details');
Route::get('/projects', [FrontendController::class, 'projects'])->name('projects');
Route::get('/project/details', [FrontendController::class, 'projectDetails'])->name('project.details');
Route::get('/terms-conditons', [FrontendController::class, 'termsConditons'])->name('terms-conditons');
Route::get('/privacy-policy', [FrontendController::class, 'privacyPolicy'])->name('privacy-policy');

Route::get('/team-members', [FrontendController::class, 'experts'])->name('experts');
Route::get('/team-member/{expert:username}', [FrontendController::class, 'expertDetails'])->name('expert.details');

//////ADMIN LOGIN CONTROLLER /////////
Route::get('/fpanel/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/fpanel/access', [AdminAuthController::class, 'access'])->name('admin.access');
Route::get('/fpanel/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::post('/fpanel/forgot-password', [AdminAuthController::class, 'sendResetLink'])->name('admin.forgot-password.send');
Route::get('/fpanel/reset-password/{token}', [AdminAuthController::class, 'showResetPasswordForm'])->name('admin.reset-password');
Route::post('/fpanel/reset-password', [AdminAuthController::class, 'resetPassword'])->name('admin.reset-password.update');


//////ADMIN CONTROLLER /////////
Route::get('/fpanel', [AdminController::class, 'dashboard'])->name('admin.dashboard');

Route::get('/fpanel/experts', [AdminController::class, 'experts'])->name('admin.experts');
Route::get('/fpanel/expert/{expert}', [AdminController::class, 'expertDetails'])->name('admin.expert.details');
Route::post('/fpanel/expert/add', [AdminController::class, 'addExpert'])->name('admin.expert.add');
Route::get('/fpanel/expert/add/form', [AdminController::class, 'addExpertForm'])->name('admin.expert.add.form');
Route::put('/fpanel/expert/{expert:username}/accept', [AdminController::class, 'accept'])->name('admin.expert.accept');
Route::put('/fpanel/expert/{expert:username}/reject', [AdminController::class, 'reject'])->name('admin.expert.reject');

Route::get('/fpanel/clients', [AdminController::class, 'clients'])->name('admin.clients');
Route::get('/fpanel/client/{client}', [AdminController::class, 'clientDetails'])->name('admin.client.details');
Route::post('/fpanel/client/create', [AdminController::class, 'createClient'])->name('admin.client.create');

Route::get('/fpanel/projects', [AdminController::class, 'projects'])->name('admin.projects');
Route::get('/fpanel/project/{project}', [AdminController::class, 'projectDetails'])->name('admin.project.details');
Route::get('/fpanel/project/assign/form', [AdminController::class, 'assignProjectForm'])->name('admin.project.assign.form');
Route::get('/fpanel/project/create/form', [AdminController::class, 'createProjectForm'])->name('admin.project.create.form');
Route::post('/fpanel/project/assign', [AdminController::class, 'assignProject'])->name('admin.project.assign');
Route::post('/fpanel/project/create', [AdminController::class, 'createProject'])->name('admin.project.create');

Route::get('/fpanel/articles', [AdminController::class, 'articles'])->name('admin.articles');
Route::post('/fpanel/article/{article}/accept', [AdminController::class, 'acceptArticle'])->name('admin.article.accept');
Route::post('/fpanel/article/{article}/reject', [AdminController::class, 'rejectArticle'])->name('admin.article.reject');


Route::get('/fpanel/teams', [AdminController::class, 'teams'])->name('admin.teams');
Route::get('/fpanel/team/add/form', [AdminController::class, 'addTeamForm'])->name('admin.team.add.form');
Route::post('/fpanel/team/add', [AdminController::class, 'addTeam'])->name('admin.team.add');


Route::get('/fpanel/services', [AdminController::class, 'services'])->name('admin.services');
Route::delete('/fpanel/delete/service/{id}', [AdminController::class, 'deleteService'])->name('admin.service.delete');
Route::post('/fpanel/service/add', [AdminController::class, 'addService'])->name('admin.service.add');
Route::post('/fpanel/service/status/{id}', [AdminController::class, 'updateStatusService']);


Route::get('/fpanel/domains', [AdminController::class, 'domains'])->name('admin.domains');
Route::delete('/fpanel/delete/domain/{id}', [AdminController::class, 'deleteDomain'])->name('admin.domain.delete');
Route::post('/fpanel/domain/status/{id}', [AdminController::class, 'updateStatusDomain']);
Route::post('/fpanel/domain/add', [AdminController::class, 'addDomain'])->name('admin.domain.add');


Route::get('/fpanel/countries', [AdminController::class, 'countries'])->name('admin.countries');
Route::post('/fpanel/country/add', [AdminController::class, 'addCountry'])->name('admin.country.add');
Route::delete('/fpanel/delete/country/{id}', [AdminController::class, 'deleteCountry'])->name('admin.country.delete');
Route::post('/fpanel/countries/config', [AdminController::class, 'configCountries'])->name('admin.countries.config');

Route::get('/fpanel/locations', [AdminController::class, 'locations'])->name('admin.locations');
Route::delete('/fpanel/delete/location/{id}', [AdminController::class, 'deleteLocation'])->name('admin.location.delete');
Route::post('/fpanel/location/status/{id}', [AdminController::class, 'updateStatusLocation']);
Route::post('/fpanel/location/add', [AdminController::class, 'addLocation'])->name('admin.location.add');


Route::get('/fpanel/categories', [CategoryController::class, 'categories'])->name('admin.categories');
Route::post('/fpanel/category/add', [CategoryController::class, 'addCategory'])->name('admin.category.add');
Route::delete('/fpanel/delete/category/{id}', [CategoryController::class, 'deleteCategory'])->name('admin.category.delete');
Route::post('/fpanel/ategories/config', [CategoryController::class, 'configCategories'])->name('admin.categories.config');
Route::put('/fpanel/category/update/{id}', [CategoryController::class, 'updateCategory'])->name('admin.category.update');

Route::get('/fpanel/myprofile', [AdminController::class, 'myprofile'])->name('admin.myprofile');
Route::post('/fpanel/myprofile/update', [AdminController::class, 'updateMyProfile'])->name('admin.myprofile.update');
Route::get('/fpanel/settings/maintenance', [AdminController::class, 'maintenance'])->name('admin.settings.maintenance');
Route::get('/fpanel/settings/email', [AdminController::class, 'email'])->name('admin.settings.email');


//////////Pages Controller////////////
Route::get('/fpanel/pages', [PageController::class, 'pages'])->name('admin.pages');
Route::get('/fpanel/page-add-form', [PageController::class, 'addForm'])->name('admin.page.add.form');
Route::post('/fpanel/page-add', [PageController::class, 'add'])->name('admin.page.add');
Route::post('/fpanel/page/status-update/{id}', [PageController::class, 'updateStatus']);
Route::delete('/fpanel/page-delete/{id}', [PageController::class, 'delete'])->name('admin.page.delete');
Route::get('/fpanel/page/edit/{id}', [PageController::class, 'edit'])->name('admin.page.edit');
Route::put('/fpanel/page-update/{id}', [PageController::class, 'update'])->name('admin.page.update');


//////////Sections Controller////////////
Route::get('/fpanel/sections', [SectionController::class, 'sections'])->name('admin.sections');
Route::get('/fpanel/home/sections', [SectionController::class, 'sections'])->name('admin.home.sections');
Route::get('/fpanel/section-add-form', [SectionController::class, 'addForm'])->name('admin.section.add.form');
Route::post('/fpanel/section-add', [SectionController::class, 'add'])->name('admin.section.add');
Route::post('/fpanel/section/status-update/{id}', [SectionController::class, 'updateStatus']);
Route::delete('/fpanel/section-delete/{id}', [SectionController::class, 'delete'])->name('admin.section.delete');
Route::get('/fpanel/section/edit/{id}', [SectionController::class, 'edit'])->name('admin.section.edit');
Route::put('/fpanel/section-update/{id}', [SectionController::class, 'update'])->name('admin.section.update');


//////////Sliders Controller////////////
// Route::get('/fpanel/sliders', [SliderController::class, 'sliders'])->name('admin.sliders');
// Route::get('/fpanel/home/sliders', [SliderController::class, 'sliders'])->name('admin.home.sliders');
// Route::get('/fpanel/slider-add-form', [SliderController::class, 'addForm'])->name('admin.slider.add.form');
// Route::post('/fpanel/slider-add', [SliderController::class, 'add'])->name('admin.slider.add');
// Route::post('/fpanel/slider/status-update/{id}', [SliderController::class, 'updateStatus']);
// Route::delete('/fpanel/slider-delete/{id}', [SliderController::class, 'delete'])->name('admin.slider.delete');
// Route::get('/fpanel/slider/edit/{id}', [SliderController::class, 'edit'])->name('admin.slider.edit');
// Route::put('/fpanel/slider-update/{id}', [SliderController::class, 'update'])->name('admin.slider.update');



///////////Gallery Controller////////////////
Route::get('/fpanel/galleries', [GalleryController::class, 'galleries'])->name('admin.galleries');
Route::get('/fpanel/gallery/add-form', [GalleryController::class, 'addForm'])->name('admin.gallery.add.form');
Route::post('/fpanel/gallery/add', [GalleryController::class, 'add'])->name('admin.gallery.add');
Route::delete('/fpanel/delete/gallery/{id}', [GalleryController::class, 'delete'])->name('admin.gallery.delete');
Route::post('/fpanel/gallery/status-update/{id}', [GalleryController::class, 'updateStatus']);
Route::get('/fpanel/gallery/elements', [GalleryController::class, 'getElements'])->name('admin.gallery.elements');

//////////Social Controller////////////
Route::get('/fpanel/socials', [SocialController::class, 'socials'])->name('admin.socials');
Route::post('/fpanel/social-add', [SocialController::class, 'add'])->name('admin.social.add');
Route::post('/fpanel/social/status-update/{id}', [SocialController::class, 'updateStatus']);
Route::delete('/fpanel/social-delete/{id}', [SocialController::class, 'delete'])->name('admin.social.delete');


//////////Contact Controller////////////
Route::get('/fpanel/contacts', [ContactController::class, 'contacts'])->name('admin.contacts');
Route::post('/fpanel/contact-add', [ContactController::class, 'add'])->name('admin.contact.add');
Route::post('/fpanel/contact/status-update/{id}', [ContactController::class, 'updateStatus']);
Route::delete('/fpanel/contact-delete/{id}', [ContactController::class, 'delete'])->name('admin.contact.delete');


//////////skills Controller////////////
Route::get('/fpanel/skills', [SkillController::class, 'skills'])->name('admin.skills');
Route::post('/fpanel/skill-add', [SkillController::class, 'add'])->name('admin.skill.add');
Route::post('/fpanel/skill/status-update/{id}', [SkillController::class, 'updateStatus']);
Route::delete('/fpanel/skill-delete/{id}', [SkillController::class, 'delete'])->name('admin.skill.delete');

//////////Interests Controller////////////
Route::get('/fpanel/interests', [InterestController::class, 'interests'])->name('admin.interests');
Route::post('/fpanel/interest-add', [InterestController::class, 'add'])->name('admin.interest.add');
Route::post('/fpanel/interest/status-update/{id}', [InterestController::class, 'updateStatus']);
Route::delete('/fpanel/interest-delete/{id}', [InterestController::class, 'delete'])->name('admin.interest.delete');



//////EXPERTS AUTH CONTROLLER /////////
Route::get('/expert/register/form', [ExpertAuthController::class, 'register'])->name('expert.register');
Route::post('/expert/register', [ExpertAuthController::class, 'createExpert'])->name('expert.register.store');
Route::get('/expert/email/verification', [ExpertAuthController::class, 'verifyEmail'])->name('expert.verification.form');
Route::post('/expert/email/verify', [ExpertAuthController::class, 'verifyCode'])->name('expert.verification');
Route::get('/expert/email/resend-code/{email}', [ExpertAuthController::class, 'resendEmailCode'])->name('expert.resend.verification');

Route::get('/expert/login', [ExpertAuthController::class, 'login'])->name('expert.login');
Route::redirect('/expert', '/expert/login');
Route::post('/expert/access', [ExpertAuthController::class, 'access'])->name('expert.access');
Route::get('/expert/logout', [ExpertAuthController::class, 'logout'])->name('expert.logout');

Route::post('/expert/forgot-password', [ExpertAuthController::class, 'sendResetLink'])->name('expert.forgot-password.send');
Route::get('/expert/reset-password/{token}', [ExpertAuthController::class, 'showResetPasswordForm'])->name('expert.reset-password');
Route::post('/expert/reset-password', [ExpertAuthController::class, 'resetPassword'])->name('expert.reset-password.update');


//////EXPERTS CONTROLLER /////////
Route::get('/expert/dashboard', [ExpertController::class, 'dashboard'])->name('expert.dashboard');

Route::get('/expert/articles', [ExpertController::class, 'articles'])->name('expert.articles');
Route::get('/expert/article/create/form', [ExpertController::class, 'createArticleForm'])->name('expert.article.create.form');
Route::post('/expert/article/create', [ExpertController::class, 'createArticle'])->name('expert.article.create');
Route::get('/expert/article/edit/form/{id}', [ExpertController::class, 'editArticleForm'])->name('expert.article.edit.form');
Route::put('/expert/article/edit/{id}', [ExpertController::class, 'editArticle'])->name('expert.article.edit');
Route::delete('/expert/delete/article/{id}', [ExpertController::class, 'deleteArticle'])->name('expert.article.delete');

Route::get('/expert/teams', [ExpertController::class, 'teams'])->name('expert.teams');

Route::get('/expert/collaborators', [ExpertController::class, 'collaborators'])->name('expert.collaborators');
Route::get('/expert/collaborator/{expert}', [ExpertController::class, 'collaboratorDetails'])->name('expert.collaborator.details');

Route::get('/expert/projects', [ExpertController::class, 'projects'])->name('expert.projects');
Route::get('/expert/project/{project}', [ExpertController::class, 'projectDetails'])->name('expert.project.details');
Route::post('/expert/project/{project}/accept', [ExpertController::class, 'acceptProject'])->name('expert.project.accept');
Route::post('/expert/project/{project}/reject', [ExpertController::class, 'rejectProject'])->name('expert.project.reject');
Route::post('/expert/project/{project}/complete', [ExpertController::class, 'completeProject'])->name('expert.project.complete');

Route::get('/expert/myprofile', [ExpertController::class, 'myprofile'])->name('expert.myprofile');
Route::post('/expert/myprofile/update', [ExpertController::class, 'updateMyProfile'])->name('expert.myprofile.update');
Route::get('/expert/parameters', [ExpertController::class, 'parameters'])->name('expert.parameters');
Route::post('/expert/parameters/save', [ExpertController::class, 'saveParameters'])->name('expert.parameters.save');
