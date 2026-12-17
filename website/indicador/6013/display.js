class Chart1 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, curveType:'none', pointSize:5 }; }
  getType(div){ return new google.visualization.LineChart(div); }
}

class Chart2 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, curveType:'none', pointSize:5 }; }
  getType(div){ return new google.visualization.LineChart(div); }
}

class Chart3 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, curveType:'none', pointSize:5 }; }
  getType(div){ return new google.visualization.LineChart(div); }
}

class Chart4 extends AbstractMap{
  constructor(info,csv,chart){ super(info,csv,chart,"Presuntos delitos sexuales contra NNA 2020-2025",null,null,'geo',false); }
}

class Display extends AbstractDisplay{
  constructor(){ super(['corechart'],[Chart1,Chart2,Chart3,Chart4]); }
}
