using Microsoft.Extensions.Configuration;
using Microsoft.AspNetCore.Mvc;
using System.Diagnostics;
using WebApplication1.Models;


public class HomeController : Controller
{
    private readonly IConfiguration _configuration; 

    public HomeController(IConfiguration configuration) // Constructor injection
    {
        _configuration = configuration;
    }

    public IActionResult Index()
    {
        // Read from the environment settings
        var mySetting = _configuration["MyCustomKey"] ?? "Not Set in Azure";
        ViewBag.AzureSetting = mySetting; 

        ViewBag.StudentName = "Jiajin Zhang";
        ViewBag.StudentId = "105967281";
        return View();
    }
}