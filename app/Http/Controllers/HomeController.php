<?php

namespace App\Http\Controllers;

use App\Interfaces\BoardingHouseRepositoryInterface;
use App\Interfaces\CategoryRepositoryInterface;
use App\Interfaces\CityRepositoryInterface;

class HomeController extends Controller
{
    private CityRepositoryInterface $cityRepository;

    private CategoryRepositoryInterface $categoryRepository;

    private BoardingHouseRepositoryInterface $boardingHouseRepositroy;

    public function __construct(
        CityRepositoryInterface $cityRepository,
        CategoryRepositoryInterface $categoryRepository,
        BoardingHouseRepositoryInterface $boardingHouseRepositroy,
    ) {
        $this->cityRepository = $cityRepository;
        $this->categoryRepository = $categoryRepository;
        $this->boardingHouseRepositroy = $boardingHouseRepositroy;
    }

    public function index()
    {
        $categories = $this->categoryRepository->getAllCategories();
        $popularBoardingHouses = $this->boardingHouseRepositroy->getPopularBoardingHouses();
        $boardingHouses = $this->boardingHouseRepositroy->getAllBoardingHouses();
        $cities = $this->cityRepository->getAllCities();

        return view('pages.home', compact('categories', 'popularBoardingHouses', 'cities', 'boardingHouses'));
    }
}