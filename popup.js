function showInfo(subject){

    let title="";
    let info="";
    
    if(subject=="html"){
    title="HTML";
    info="HTML is used to create the structure of websites. It helps to design web pages using tags and elements.";
    }
    
    if(subject=="css"){
    title="CSS";
    info="CSS is used to style web pages. It controls colors, layout, fonts and responsiveness.";
    }
    
    if(subject=="php"){
    title="PHP";
    info="PHP is a server side scripting language used to create dynamic websites and connect with databases.";
    }
    
    if(subject=="python"){
    title="Python";
    info="Python is widely used in data science for data analysis, visualization and machine learning.";
    }
    
    if(subject=="ml"){
    title="Machine Learning";
    info="Machine Learning allows systems to learn from data and make predictions.";
    }
    
    if(subject=="ai"){
    title="Artificial Intelligence";
    info="AI helps machines perform tasks that normally require human intelligence.";
    }
    
    if(subject=="c"){
    title="C Programming";
    info="C is a basic programming language used to understand programming logic.";
    }
    
    if(subject=="java"){
    title="Java";
    info="Java is used to develop desktop, web and mobile applications.";
    }
    
    if(subject=="cpp"){
    title="C++";
    info="C++ is used for system software, game development and high performance applications.";
    }
    
    document.getElementById("title").innerText=title;
    document.getElementById("info").innerText=info;
    
    document.getElementById("popup").style.display="flex";
    
    }
    
    function closePopup(){
    document.getElementById("popup").style.display="none";
    }