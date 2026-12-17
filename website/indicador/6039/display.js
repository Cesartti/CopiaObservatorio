class Chart1 extends AbstractChart{
  getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, curveType:'none', pointSize:5 }; }
  getType(div){ return new google.visualization.LineChart(div); }
}

class Chart2 extends AbstractMap{
  constructor(info,csv,chart){ super(info,csv,chart,"Participación de irrespeto y desacato (%)",null,null,'geo',false); }
}

class Display extends AbstractDisplay{
  constructor(){ super(['corechart'],[Chart1,Chart2]); }
}
