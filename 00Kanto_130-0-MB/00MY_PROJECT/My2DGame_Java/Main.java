package main;

import javax.swing.JFrame;

import main.GamePanel;

public class Main {
    public void main (String[] args) {

        JFrame window = new JFrame() ;
        window.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        window.setResizable(false);
        window.setTitle("My 2D Java Game");

        GamePanel gamePanel = new GamePanel() ;
        window.add(gamePanel) ;
        window.pack(); //causes this window to be sized to fit the preferred size and layouts of its subcomponent

        window.setLocationRelativeTo(null) ; //The window will be displayed at the center of the screen
        window.setVisible(true) ;
    }
}