class Chart1 extends AbstractChart{
	getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical']}, pointSize:5, legend:{position:'none'} }; }
	getType(div){ return new google.visualization.LineChart(div); }
}

class Chart2 extends AbstractMap{
	constructor(info,csv,chart){
		super(info,csv,chart,"Índice (0 a 100)",null,null,'geo',false);
	}
}

class Chart3 extends AbstractChart{
	getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical'], minValue:0}, isStacked:true, bar:{groupWidth:'70%'} }; }
	getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart4 extends AbstractChart{
	getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical'], minValue:0}, isStacked:false, bar:{groupWidth:'70%'} }; }
	getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart5 extends AbstractChart{
	getOptions(info){ return { orientation:'vertical', seriesType:'bars', isStacked:true,
		series:{2:{type:'line', lineWidth:2}, 3:{type:'line', lineWidth:2, lineDashStyle:[4,4]}},
		colors:['#1b7a43','#d8a21d','#1f2937','#94a3b8'], legend:{position:'top', maxLines:3}, hAxis:{title:info['vertical']},
		chartArea:{left:170, top:50, width:'70%', height:'78%'} }; }
	getType(div){ return new google.visualization.ComboChart(div); }
}

class Chart6 extends AbstractChart{
	getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical'], minValue:0}, isStacked:false, bar:{groupWidth:'70%'} }; }
	getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart7 extends AbstractChart{
	getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical'], minValue:0}, isStacked:true, bar:{groupWidth:'70%'} }; }
	getType(div){ return new google.visualization.ColumnChart(div); }
}

class Chart8 extends AbstractChart{
	getOptions(info){ return { hAxis:{title:info['horizontal']}, vAxis:{title:info['vertical'], minValue:0}, colors:['#1b7a43','#d8a21d'], legend:{position:'top'} }; }
	getType(div){ return new google.visualization.ColumnChart(div); }
}

class Display extends AbstractDisplay{
	constructor(){
		super(['corechart'],[Chart1,Chart2,Chart3,Chart4,Chart5,Chart6,Chart7,Chart8]);
	}
}
